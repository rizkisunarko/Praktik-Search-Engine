<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\Process\Process; // Tambahkan ini di bagian atas
use Symfony\Component\Process\Exception\ProcessFailedException;
use Illuminate\Support\Facades\Log;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');
        $rank = $request->input('rank');
        // Jika query kosong, kembalikan list kosong
        if (empty($query)) {
            return response()->json([]);
        }

        // Gunakan array-based Process agar Symfony menangani escaping lintas OS
        $args = ['python', 'query.py', 'index_buku.pickle', (string)($rank ?? ''), $query];
        $process = new Process($args, public_path());

        try {
            $process->run();

            if (!$process->isSuccessful()) {
                $stderr = $process->getErrorOutput();
                Log::error('Search process failed', ['stderr' => $stderr]);
                // Encode stderr supaya tidak menyebabkan JSON encoding error jika mengandung byte non-UTF8
                return response()->json(['error' => 'process_failed', 'message' => 'See raw_b64 for details', 'raw_b64' => base64_encode($stderr)], 200);
            }

            $output = $process->getOutput();
            $data = json_decode($output, true);

            if ($data === null) {
                Log::error('Search returned invalid JSON', ['output' => $output]);
                // jangan masukkan raw output mentah langsung; encode ke base64 untuk keselamatan
                return response()->json(['error' => 'invalid_json', 'message' => 'invalid_json_output', 'raw_b64' => base64_encode($output)], 200);
            }

            return response()->json($data);
        } catch (ProcessFailedException $e) {
            Log::error('Search process exception', ['exception' => $e->getMessage()]);
            return response()->json(['error' => 'exception', 'message' => $e->getMessage()], 200);
        }
    }
}
