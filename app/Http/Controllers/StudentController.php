<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    const API_URL = 'http://localhost:8000/api/student';

    // ── Tampilkan semua data ──────────────────────────
    public function index(Request $request)
    {
        $currentUrl = url()->current();
        $client = new Client();
        $url = static::API_URL;

        if ($request->input('page') != '') {
            $url .= '?page=' . $request->input('page');
        }

        $response     = $client->request('GET', $url);
        $content      = $response->getBody()->getContents();
        $contentArray = json_decode($content, true);
        $students     = $contentArray['data'];

        // Perbaiki URL pagination agar mengarah ke client (8001)
        foreach ($students['links'] as $key => $value) {
            $students['links'][$key]['url2'] = str_replace(
                static::API_URL, $currentUrl, $value['url']
            );
        }

        return view('student.index', ['students' => $students]);
    }

    // ── Simpan data baru ──────────────────────────────
    public function store(Request $request)
    {
        $parameter = [
            'nim'           => $request->nim,
            'nama'          => $request->nama,
            'prodi'         => $request->prodi,
            'tanggal_lahir' => $request->tanggal_lahir,
            'email'         => $request->email,
            'alamat'        => $request->alamat,
        ];

        $client   = new Client();
        $response = $client->request('POST', static::API_URL, [
            'headers' => ['Content-type' => 'application/json'],
            'body'    => json_encode($parameter),
        ]);

        $content      = $response->getBody()->getContents();
        $contentArray = json_decode($content, true);

        if ($contentArray['status'] != true) {
            return redirect()->to('student')
                ->withErrors($contentArray['data'])
                ->withInput();
        }

        return redirect()->to('student')
            ->with('success', $contentArray['message']);
    }

    // ── Form edit data ────────────────────────────────
    public function edit(string $id)
    {
        $client   = new Client();
        $response = $client->request('GET', static::API_URL . "/$id");
        $content  = $response->getBody()->getContents();
        $arr      = json_decode($content, true);

        if ($arr['status'] != true) {
            return redirect()->to('student')
                ->withErrors($arr['message']);
        }

        return view('student.index', ['student' => $arr['data']]);
    }

    // ── Update data ───────────────────────────────────
    public function update(Request $request, string $id)
    {
        $parameter = [
            'nim'           => $request->nim,
            'nama'          => $request->nama,
            'prodi'         => $request->prodi,
            'tanggal_lahir' => $request->tanggal_lahir,
            'email'         => $request->email,
            'alamat'        => $request->alamat,
        ];

        $client   = new Client();
        $response = $client->request('PUT', static::API_URL . "/$id", [
            'headers' => ['Content-type' => 'application/json'],
            'body'    => json_encode($parameter),
        ]);

        $content      = $response->getBody()->getContents();
        $contentArray = json_decode($content, true);

        if ($contentArray['status'] != true) {
            return redirect()->to('student')
                ->withErrors($contentArray['data'])
                ->withInput();
        }

        return redirect()->to('student')
            ->with('success', 'Data berhasil diupdate');
    }

    // ── Hapus data ────────────────────────────────────
    public function destroy(string $id)
    {
        $client   = new Client();
        $response = $client->request('DELETE', static::API_URL . "/$id");
        $content  = $response->getBody()->getContents();
        $arr      = json_decode($content, true);

        if ($arr['status'] != true) {
            return redirect()->to('student')
                ->withErrors($arr['message']);
        }

        return redirect()->to('student')
            ->with('success', 'Data berhasil dihapus');
    }
}