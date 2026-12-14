<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrdersController extends Controller
{
    // Alamat Web Service (LumenServiceApp)
    private $apiUrl = 'http://localhost:8000/public/orders';

    /**
     * Request GET ke Web Service JSON, lalu tampilkan dalam bentuk HTML.
     */
    public function getRequestJson(Request $request)
    {
        $headers = ['Accept: application/json'];

        // Inisialisasi curl
        $ch = curl_init();
        // Hasil request dikembalikan sebagai string (tidak langsung dicetak)
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Set url
        curl_setopt($ch, CURLOPT_URL, $this->apiUrl);
        // Set header
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Eksekusi
        $result = curl_exec($ch);
        // Tutup curl
        curl_close($ch);

        // Ubah response JSON menjadi array PHP
        $response = json_decode($result, true);

        return view('orders/getRequestJson', [
            'results' => $response['data'] ?? [],
            'message' => $response['message'] ?? 'Gagal terhubung ke Web Service',
        ]);
    }

    /**
     * Request POST ke Web Service JSON (menambah komentar pada sebuah order).
     */
    public function postRequestJson(Request $request)
    {
        $headers = ['Accept: application/json', 'Content-Type: application/json'];

        // ID order yang dikomentari, bisa diganti lewat ?order_id=...
        $data = [
            'order_id' => (int) $request->query('order_id', 1),
            'name' => 'Faujan',
            'comment' => 'Ini komentar dari Lumen Client App',
        ];

        // Body dikirim sebagai raw JSON karena Content-Type: application/json
        $dataJSON = json_encode($data);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $this->apiUrl);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Set data POST
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJSON);
        $result = curl_exec($ch);
        curl_close($ch);

        $response = json_decode($result, true);

        return view('orders/postRequestJson', [
            'result' => $response['data'] ?? [],
            'message' => $response['message'] ?? 'Gagal terhubung ke Web Service',
            'errors' => $response['errors'] ?? [],
        ]);
    }

        /**
     * Ambil daftar order dari web service (untuk pilihan dropdown di form).
     */
    private function getOrders()
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $this->apiUrl);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
        $result = curl_exec($ch);
        curl_close($ch);

        $response = json_decode($result, true);
        return $response['data'] ?? [];
    }

    /**
     * Tampilkan form tambah komentar.
     */
    public function commentForm(Request $request)
    {
        return view('orders/commentForm', [
            'orders' => $this->getOrders(),
            'status' => null,
            'message' => null,
            'errors' => [],
            'old' => [],
        ]);
    }

    /**
     * Proses submit form: kirim data ke web service dengan POST.
     */
    public function commentSubmit(Request $request)
    {
        $data = [
            'order_id' => (int) $request->input('order_id'),
            'name'     => $request->input('name'),
            'comment'  => $request->input('comment'),
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $this->apiUrl);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json', 'Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $result = curl_exec($ch);
        // Ambil status code HTTP dari web service (201 = berhasil)
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $response = json_decode($result, true);
        $success = ($code === 201);

        return view('orders/commentForm', [
            'orders'  => $this->getOrders(),
            'status'  => $success ? 'success' : 'danger',
            'message' => $response['message'] ?? 'Gagal terhubung ke Web Service',
            'errors'  => $response['errors'] ?? [],
            // Jika berhasil, form dikosongkan. Jika gagal, isian lama dipertahankan.
            'old'     => $success ? [] : $data,
        ]);
    }
}