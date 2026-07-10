<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        // 1. Validate ទិន្នន័យទាំង ៣ ដែលផ្ញើមកពី React Form
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required|string',
        ]);

        try {
            // 2. ធ្វើការងារត្រង់នេះ (ឧទាហរណ៍៖ រក្សាទុកក្នុង Database ឬ ផ្ញើអ៊ីមែល)
            // ឧទាហរណ៍៖ Contact::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your message! We will get back to you soon.'
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'error' => 'Server Error',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}