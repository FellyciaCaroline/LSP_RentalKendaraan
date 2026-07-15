<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $announcements = Announcement::all();
        return view('Admin.Announcement.index', compact('announcements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.announcement.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
        ], [
            'title.required' => 'Title wajib diisi.',
            'content.required' => 'Content wajib diisi.'
        ]);

        Announcement::create([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return redirect()
            ->route('admin.announcement.index')
            ->with('success', 'Announcement berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Announcement $announcement)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        return view('Admin.Announcement.edit', compact('announcement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'content' => 'required'
        ], [
            'title.required' => 'Title wajib diisi.',
            'content.required' => 'Content wajib diisi.'
        ]);

        // $cityName = ucwords(strtolower(trim($request->city_name)));

        $announcement->update([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return redirect()
            ->route('admin.announcement.index')
            ->with('success', 'Data announcement berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);

        $announcement->delete();

        return redirect()
            ->route('admin.announcement.index')
            ->with('success', 'Announcement berhasil dihapus.');
    }
}
