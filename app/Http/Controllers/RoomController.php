<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::all();
        return view('rooms.index', compact('rooms'));
    }

    public function store(Request $request)
    {
        // Perbaikan validasi: 'unique:rooms,room_name'
        $request->validate([
            'room_name' => 'required|string|max:255|unique:rooms,room_name',
        ]);

        Room::create([
            'room_name' => $request->room_name
        ]);

        return redirect()->route('rooms.index')->with('success', 'Ruangan berhasil disimpan!');
    }

    public function update(Request $request, Room $room)
    {
        // Validasi unik kecuali ID ruangan yang sedang diedit
        $request->validate([
            'room_name' => 'required|string|max:255|unique:rooms,room_name,' . $room->id,
        ]);

        $room->update([
            'room_name' => $request->room_name
        ]);

        return redirect()->route('rooms.index')->with('success', 'Data ruangan diperbarui!');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Ruangan berhasil dihapus!');
    }
}