<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BalanceHistoriesExport;
use Faker\Provider\ar_EG\Person;

class ReportsController extends Controller
{
    private function variables($variables = null)
    {
        $variables['header_routes'] = ' 
								<li class="breadcrumb-item">Reports</li> 
								<li class="breadcrumb-item active">' . $variables['judul'] . '</li>
							 ';
        return $variables;
    }

    function sqlUnBindgings($query, $bindings)
    {
        echo '<pre>';
        foreach ($bindings as $key => $value) {
            // Escape string
            if (is_string($value)) {
                $value = "'" . addslashes($value) . "'";
            } elseif (is_null($value)) {
                $value = 'NULL';
            }

            // Replace named parameters
            if (is_string($key)) {
                $query = str_replace(':' . $key, $value, $query);
            } else {
                // Positional binding (if used)
                $query = preg_replace('/\?/', $value, $query, 1);
            }
        }

        return $query;
    }


    public function balance_histories(Request $request)
    {
        $client_id = session('client_selected');
        $variables['judul'] = 'Transaction History';
        $variables['layout'] = 'layouts.base_view';
        $columns = [
            "a.name" => "Client Name",
            "to_char(b.created_at, 'YYYY-MM-DD HH24:MI:SS')" => "Mutation Date",
            "b.from_balance" => "From Balance (Rp)",
            "b.amount" => "Mutation (Rp)",
            "b.to_balance" => "To Balance (Rp)",
            "b.doc_type" => "Doc. Type",
            "COALESCE(c.broadcast_to_number, c2.doc_number)" => "Doc. Number",
        ];
        $operators = ["=", "!=", ">", ">=", "<", "<=", "ILIKE"];

        if (!$request->has('type')) {
            return view('reports.balance_histories', [
                'variables' => $this->variables($variables),
                'f_columns' =>  $columns,
                'column_keys' =>  array_keys($columns), // => ini yang akan dipakai DataTables
                'f_operators' =>  $operators,
            ]);
        }

        // Filter default tanggal
        $start_date = $request->start_date ?? date('Y-m-01');
        $end_date = $request->end_date ?? date('Y-m-d');

        $bindings = [
            'client_id' => $client_id,
            'start_date' => $start_date,
            'end_date' => $end_date,
        ];

        // Base SQL
        $sql = "SELECT 
                    b.id,
                    a.name AS client_name,
                    to_char(b.created_at, 'YYYY-MM-DD HH24:MI:SS') AS mutation_date,
                    b.from_balance,
                    b.amount AS mutation,
                    b.to_balance,
                    b.doc_id,
                    b.doc_type,
                    COALESCE(c.broadcast_to_number, c2.doc_number) AS doc_number
                FROM m_clients a 
                JOIN t_client_balance_cuts b ON a.id = b.client_id
                LEFT JOIN t_client_broadcasts c 
                    ON c.id = b.doc_id AND trim(b.doc_type) = 'Broadcast'
                LEFT JOIN t_client_deposit c2 
                    ON c2.id = b.doc_id AND trim(b.doc_type) = 'Deposit' AND c.broadcast_id IS NULL
                WHERE a.id=:client_id AND DATE(b.created_at) BETWEEN :start_date AND :end_date";

        //filter header
        if ($request->has('filters')) {
            // Decode JSON ke array
            $filters = $request->filters;
            if (is_string($filters)) {
                $filters = json_decode($filters, true);
            }

            // Cek kalau decode berhasil
            if (is_array($filters)) {
                foreach ($filters as $index => $filter) {
                    if (!isset($filter['column'], $filter['operator'], $filter['value'])) {
                        continue;
                    }

                    $col = $filter['column'];
                    $op = strtoupper($filter['operator']);
                    $paramKey = "filter_{$index}";
                    if (in_array($op, $operators)) {
                        $sql .= " AND {$col} {$op} :{$paramKey}";
                        $bindings[$paramKey] = $op === 'ILIKE' ? "%{$filter['value']}%" : $filter['value'];
                    }
                }
            }
        }

        // inputan Search filter
        if (($request->has('search') && $request->search['value'] != '') || $request->has('search_excel') && $request->search_excel != '') {
            $search = $request->search['value'] ?? $request->search_excel;
            $bindings['search'] = "%{$search}%";

            $whereParts = [];
            foreach (array_keys($columns) as $col) {
                $whereParts[] = "{$col}::TEXT ILIKE :search";
            }

            // Gabungkan semua kondisi OR jadi satu string
            $sql .= " AND (" . implode(" OR ", $whereParts) . ")";
        }

        // Total data //taruh disini saat variable $sql belum di limit
        $count_sql = "SELECT COUNT(0) AS total FROM ({$sql}) AS count_query";
        $total = DB::selectOne($count_sql, $bindings)->total;

        // Sorting dan Paging (untuk datatable list)
        if ($request->type == 'list') {
            $columns = array('b.id', array_keys($columns)); //agar order by kolom 0 yg di set di datable diarahinnya ke kolom id
            $orderColumn = $columns[$request->order[0]['column']] ?? 'id';
            $orderDir = $request->order[0]['dir'] ?? 'desc';
            $sql .= " ORDER BY {$orderColumn} {$orderDir}";

            $start = (int)$request->start;
            $length = (int)$request->length;
            $sql .= " OFFSET {$start} LIMIT {$length}";
            // print_r($this->sqlUnBindgings($sql, $bindings));
            // exit;
            $data = DB::select($sql, $bindings);

            $result = [];
            $no = $start + 1;
            foreach ($data as $row) {
                $result[] = [
                    $no++,
                    $row->client_name,
                    $row->mutation_date,
                    number_format($row->from_balance, 2, ',', '.'),
                    number_format($row->mutation, 2, ',', '.'),
                    number_format($row->to_balance, 2, ',', '.'),
                    $row->doc_type,
                    $row->doc_number,
                ];
            }

            return response()->json([
                "draw" => intval($request->draw),
                "recordsTotal" => $total,
                "recordsFiltered" => $total,
                "data" => $result,
            ]);
        } else if ($request->type == 'excel_all') {
            $sql .= " ORDER BY b.id ASC";
            $data = DB::select($sql, $bindings);
            return Excel::download(new BalanceHistoriesExport(collect($data)), 'balance_histories.xlsx');
        } else if ($request->type == 'print_all') {
            $sql .= " ORDER BY b.id ASC";
            $data = DB::select($sql, $bindings);
            $variables['layout'] = 'layouts.base_print';
            return view('reports.balance_histories', [
                'variables' => $this->variables($variables),
                'datas' => $data
            ]);
        }
    }
}
