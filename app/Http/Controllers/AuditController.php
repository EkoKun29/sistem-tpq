<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Audit;
use App\Models\DetailAudit;
use Auth;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;


class AuditController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stok = Audit::where('id_user', Auth::id())->orderBy('id', 'DESC')->paginate(10);
        // dd($stok);
        return view('audit.index', compact('stok'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $client1 = new Client();

        $api1 = 'https://gudangal.com/api/sales';

        $response1 = $client1->request('GET', $api1, [
            'verify'  => false,
        ]);

        $data1 = json_decode($response1->getBody());
        $sales = collect($data1);
        return view('audit.form', compact('sales'));


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $sama = Audit::where('tanggal', date('Y-m-d'))->where('sales', $request->sales)->where('id_user', Auth::user()->id)->first();

        if($sama){

            $id_audit = $sama->id;
        }else{
            $audit = New Audit;
            $audit->tanggal = date('Y-m-d');
            $audit->sales = $request->sales;
            $audit->id_user = Auth::user()->id;
            $audit->save();
            $id_audit = $audit->id;
        }

        return redirect()->route('audit.formDetailAudit', $id_audit);

    }

    public function form_detail_audit($id){
        $audit = Audit::find($id);
        $client1 = new Client();

        $api1 = 'https://gudangal.com/api/daftar-produk';

        $response1 = $client1->request('GET', $api1, [
            'verify'  => false,
        ]);

        $data1 = json_decode($response1->getBody());
        $produk = collect($data1);

        return view('audit.form-detail', compact('produk', 'audit'));
    }

    public function simpan_detail_store(Request $request, $id){
        $client1 = new Client();

        $api1 = 'https://gudangal.com/api/cari-produk/'.$request->produk;

        $response1 = $client1->request('GET', $api1, [
            'verify'  => false,
        ]);

        $data1 = json_decode($response1->getBody());
        $produk = collect($data1);

        $total = $request->dus * $produk['isi_perdus'] + $request->btl;
        $detail = DetailAudit::where('id_audit', $id)->where('produk', $produk['nama'])->first();
        if($detail){
            $detail->dus = $detail->dus + $request->dus;
            $detail->btl = $detail->btl + $request->btl;
            $detail->total = $detail->total + $total;
            $detail->save();
        }else{
            $new_detail = new DetailAudit;
            $new_detail->id_audit = $id; 
            $new_detail->produk = $produk['nama']; 
            $new_detail->dus = $request->dus; 
            $new_detail->btl = $request->btl; 
            $new_detail->total = $total; 
            $new_detail->save(); 
        }

        return redirect()->back()->with('info', 'Produk sudah ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $audit = DetailAudit::find($id);
        $audit->delete();
        return redirect()->back()->with('info', 'Produk sudah ditambahkan');

    }
}
