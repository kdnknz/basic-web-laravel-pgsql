<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ClientsController extends Controller
{

    public function index(Request $request)
    {
        if ($request->ajax()) {
            // $query = Client::where('delete_flag', 0);
            $query = Client::select('m_clients.*');

            // Searching
            if ($request->has('search') && $request->search['value'] != '') {
                $search = $request->search['value'];
                $query->where(function ($q) use ($search) {
                    $q->where('m_clients.name', 'ilike', "%{$search}%")
                        ->orWhere('m_clients.name', 'ilike', "%{$search}%")
                        ->orWhere('m_clients.pic', 'ilike', "%{$search}%")
                        ->orWhere('m_clients.balance', 'ilike', "%{$search}%")
                        ->orWhere('m_clients.status', 'ilike', "%{$search}%")
                        ->orWhere('m_clients.created_at', 'ilike', "%{$search}%");
                });
            }

            $total = $query->count();

            // Sorting
            $columns = ['id', 'name', 'pic', 'balance', 'status', 'created_at'];
            $orderColumn = $columns[$request->order[0]['column']] ?? 'created_at';
            $orderDir = $request->order[0]['dir'] ?? 'desc';

            $query->orderBy($orderColumn, $orderDir);

            // Pagination
            $start = $request->start;
            $length = $request->length;
            $data = $query->skip($start)->take($length)->get();

            // Format data
            $result = [];
            $no = $start + 1;
            foreach ($data as $row) {
                $result[] = [
                    $no++,
                    '<a href="' . route('clients.show', $row->id) . '">' . $row->name . '</a>',
                    $row->pic,
                    $row->status,
                    number_format($row->balance, 0, ',', '.'),
                    // '<a href="' . route('clients.edit', $row->id) . '" class="btn btn-outline-warning btn-xs" data-toggle="tooltip" data-placement="top" title="Edit ' . $row->name . '?"><i class="fas fa-edit"></i></a>
                    // <a href="' . route('clients.destroy', $row->id) . '" class="btn btn-outline-danger btn-xs" data-toggle="tooltip" data-placement="top" title="Delete ' . $row->name . '?" onclick="notificationBeforeDelete(event, this)"><i class="fas fa-remove"></i></a>'
                ];
            }

            return response()->json([
                "draw" => intval($request->draw),
                "recordsTotal" => $total,
                "recordsFiltered" => $total,
                "data" => $result,
            ]);
        }

        return view('m-clients.index', [
            'variables' => $this->variables()
        ]);
    }

    public function create()
    {
        $variables['judul'] = 'Add data';
        return view('m-clients.form', [
            'data' => json_decode(json_encode(array('id' => 0, 'version' => 0))),
            'variables' => $this->variables($variables)
        ]);
    }

    public function edit(Client $client)
    {
        $variables['judul'] = 'Edit data';
        return view('m-clients.form', [
            'data' => $client,
            'variables' => $this->variables($variables)
        ]);
    }

    private function variables($variables = null)
    {
        $variables['header_routes'] = ' 
								<li class="breadcrumb-item">Master</li>  
								<li class="breadcrumb-item active">Client</li>
							 ';
        return $variables;
    }

    public function store(Request $request, $prm_id)
    {
        $client = null;
        if ($prm_id)
            $client = Client::findOrFail($prm_id); // Jika tidak ditemukan, otomatis throw 404

        // Validasi untuk description dan data items
        $rules = [
            'version' => 'required|numeric|min:0',
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('m_clients', 'name')->ignore($client?->id),
            ],
            'channel_pa_customer_id' => 'nullable|numeric',
            'channel_integration_id' => 'nullable|string|max:100',
            'channel_account_name' => 'nullable|string|max:100',
            'channel_phone_number' => 'nullable|string|max:16',
            'channel_sender_name' => 'nullable|string|max:64',
            'channel_sender_email' => 'nullable|string|email|max:64',
            'channel_api_token' => 'nullable|string|max:100',
            'pic' => 'nullable|string|max:64',
            'pic_phone' => 'nullable|string|max:16',
            'email' => 'nullable|string|email|max:64',
            'address' => 'nullable|string|max:256',
        ];

        $messages = [];
        $saveData = $request->validate($rules, $messages);

        // echo '<pre>';
        // print_r($saveData);
        // exit; 
        try {
            DB::beginTransaction();
            // Jika ada $client, berarti update
            if ($client) {
                $client->update(array_merge($saveData, [
                    'updated_by' => $this->logged_user_id,
                ]));
                $notif = 'Updated successfully.';
            } else {
                // Jika tidak ada $client, berarti create
                $client = Client::create(array_merge($saveData, [
                    'created_by' => $this->logged_user_id,
                ]));
                $notif = 'Successfully created.';
            }

            DB::commit();
            return response()->json(['success', $notif]);
        } catch (\Exception $e) {
            DB::rollback();

            $notif = $this->getErrorCatch($e->getMessage());
            return response()->json(['warning', $notif]);
        }
    }

    public function show(Client $client)
    {
        $client->load(['creator', 'modificator']);
        $variables['judul'] = 'View data ID#' . $client->id;
        return view('m-clients.show', [
            'data' => $client,
            'variables' => $this->variables($variables)
        ]);
    }

    public function destroy(Client $client)
    {
        if ($client->delete_flag == 0) {
            $client->update([
                'delete_flag' => 1,
                'status' => 'Inactive',
                'inactive_date' => date('Y-m-d H:i:s'),
                'updated_by' => $this->logged_user_id
            ]);

            return redirect()->route('clients.index')
                ->with('success', 'Successfully inactive');
        } else {
            $client->update([
                'delete_flag' => 0,
                'status' => 'Active',
                'inactive_date' => null,
                'updated_by' => $this->logged_user_id
            ]);

            return redirect()->route('clients.index')
                ->with('success', 'Successfully activated');
        }
    }

    private function getErrorCatch($e)
    {
        if (strpos($e, '#error#') !== false) {
            $e = explode('#error#', $e);
            $e = $e[1];
        }

        return $e;
    }
}
