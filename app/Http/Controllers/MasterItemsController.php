<?php
namespace App\Http\Controllers;

use App\Models\MasterItem;
use Illuminate\Http\Request;

use App\Exports\MasterItemsExport; 
use Maatwebsite\Excel\Facades\Excel;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

public function search(Request $request)
{
    $kode = $request->kode;
    $nama = $request->nama;
    $hargamin = $request->hargamin;
    $hargamax = $request->hargamax;

    $data_search = MasterItem::with('categories');
    if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
    if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');

    if (!empty($hargamin)) { $data_search = $data_search->where('harga_beli', '>=', $hargamin);}
    if (!empty($hargamax)) {$data_search = $data_search->where('harga_beli', '<=', $hargamax);}

    $data_search = $data_search->orderBy('id')->get();
    return json_encode([
        'status' => 200,
        'data' => $data_search
    ]);
}
    public function exportExcel()
    {
        $items = \App\Models\MasterItem::with('categories')->get();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=master_items.xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo '<table border="1">';
        echo '<tr>
                <th style="background-color: #f2f2f2;">No</th>
                <th style="background-color: #f2f2f2;">Nama Kategori</th>
                <th style="background-color: #f2f2f2;">Nama Items</th>
                <th style="background-color: #f2f2f2;">Nama Supplier</th>
                <th style="background-color: #f2f2f2;">Harga</th>
                <th style="background-color: #f2f2f2;">Laba</th>
                <th style="background-color: #f2f2f2;">Harga Jual</th>
            </tr>';

        foreach($items as $key => $item) {
            $kategori = $item->categories->pluck('nama')->implode(', ');
            $hargaJual = $item->harga_beli + $item->laba;

            echo "<tr>
                    <td>" . ($key + 1) . "</td>
                    <td>$kategori</td>
                    <td>{$item->nama}</td>
                    <td>{$item->supplier}</td>
                    <td>{$item->harga_beli}</td>
                    <td>{$item->laba}</td>
                    <td>$hargaJual</td>
                </tr>";
        }
        echo '</table>';
        exit;
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = MasterItem::find($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::where('kode', $kode)->first();
        return view('master_items.single.index', $data);
    }

    
    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'foto_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'nama' => 'required', 
        ]);

        if ($method == 'new') {
            $data_item = new MasterItem;
            $lastItem = MasterItem::orderBy('id', 'desc')->first();
            $nextId = $lastItem ? $lastItem->id + 1 : 1;
            $kode = str_pad($nextId, 5, '0', STR_PAD_LEFT);
        } else {
            $data_item = MasterItem::find($id);
            $kode = $data_item->kode;
        }

        if ($request->hasFile('foto_file')) {
            $file = $request->file('foto_file');
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $data_item->foto = $base64;
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;

        $data_item->save();

        if ($request->has('categories')) {
            $data_item->categories()->sync($request->categories);
        }

        return redirect('master-items');
    }

        private function getRandomSupplier()
        {
            $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];
            $random = rand(0,4);
            return $array[$random];
        }

    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        $random = rand(0,4);
        return $array[$random];
    }

}
