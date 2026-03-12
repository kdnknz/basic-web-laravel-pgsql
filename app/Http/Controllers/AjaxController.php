<?php

namespace App\Http\Controllers;

use App\Models\CashAdvance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AjaxController extends Controller
{

    public function getCA($id)
    {
        $datas = CashAdvance::with('details')->findOrFail($id);

        // Hapus debug kalau udah selesai
        // echo '<pre>'; print_r($datas); exit;

        $html = '';
        $itemIndex = 0;
        foreach ($datas->details as $detail) {
            $bill = '';
            if ($detail->bill)
                $bill = 'checked';

            $html .= '
                        <tr>
                            <td>
                                <button type="button" class="btn btn-outline-danger btn-xs" onclick="this.closest(\'tr\').remove();calculate();">
                                    <i class="fas fa-remove"></i>
                                </button>
                            </td>
                            <td>
                                <input type="text" name="items[' . $itemIndex . '][item_name]" value="' . $detail->item_name . '" class="form-control" required readonly>
                                <input type="hidden" name="items[' . $itemIndex . '][item_id]" value="' . $detail->item_id . '" required>
                            </td>
                            <td>
                                <input type="date" name="items[' . $itemIndex . '][date]" value="' . $detail->date . '" class="form-control" required style="background-color:#fefeff">
                            </td>
                            <td>
                                <input type="number" name="items[' . $itemIndex . '][amount]" value="' . $detail->amount . '" min="0" class="form-control hanya_angka" required oninput="calculate()">
                            </td>
                            <td class="text-center align-middle">
                                <input type="checkbox" name="items[' . $itemIndex . '][bill]" ' . $bill . '>
                            </td>
                            <td>
                                <input type="text" name="items[' . $itemIndex . '][remark]" value="' . $detail->remark . '" class="form-control">
                            </td>
                        </tr>
                    ';
            $itemIndex++;
        }

        return response()->json(['html' => $html]);
    }
}
