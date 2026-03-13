<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function show(Appointment $appointment)
    {
        $this->authorize('accessChat', $appointment);
        
        return view('chat.room', compact('appointment'));
    }

    public function getMessages(Appointment $appointment)
    {
        $this->authorize('accessChat', $appointment);

        $messages = $appointment->messages()
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    public function sendMessage(Request $request, Appointment $appointment)
    {
        $this->authorize('sendMessage', $appointment);

        $request->validate([
            'message' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf,doc,docx,txt|max:10240', // Max 10MB
        ]);

        if (!$request->message && !$request->hasFile('attachment')) {
            return response()->json(['error' => 'Pesan atau lampiran tidak boleh kosong.'], 422);
        }

        $data = [
            'appointment_id' => $appointment->id,
            'sender_id' => Auth::id(),
            'message' => $request->message,
        ];

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            // Simpan file ke storage/app/public/chat-attachments
            $path = $file->store('chat-attachments', 'public');
            
            $data['attachment_url'] = asset('storage/' . $path);
            $data['mime_type'] = $file->getClientMimeType();
            $data['file_name'] = $file->getClientOriginalName();
        }

        $message = Message::create($data);

        return response()->json($message);
    }
}