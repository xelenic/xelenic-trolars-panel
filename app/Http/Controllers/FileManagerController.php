<?php

namespace App\Http\Controllers;

use App\Services\FileManagerService;
use Illuminate\Http\Request;

class FileManagerController extends Controller
{

    public function index(Request $request, FileManagerService $fileManager)
    {
        $path = $request->get('path', '');
        
        try {
            $items = $fileManager->listDirectory($path);
            return view('files.index', compact('items', 'path'));
        } catch (\Exception $e) {
            return redirect()->route('files.index')->with('error', $e->getMessage());
        }
    }

    public function show(Request $request, FileManagerService $fileManager)
    {
        $path = $request->get('path');
        
        try {
            $content = $fileManager->readFile($path);
            return view('files.editor', compact('content', 'path'));
        } catch (\Exception $e) {
            return redirect()->route('files.index')->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, FileManagerService $fileManager)
    {
        $request->validate([
            'path' => 'required|string',
            'content' => 'required|string',
        ]);

        try {
            $fileManager->writeFile($request->path, $request->content);
            return redirect()->route('files.index', ['path' => dirname($request->path)])->with('success', 'File saved successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function store(Request $request, FileManagerService $fileManager)
    {
        $request->validate([
            'path' => 'required|string',
            'name' => 'required|string',
            'type' => 'required|in:file,directory',
        ]);

        try {
            $fullPath = ($request->path ? $request->path . '/' : '') . $request->name;
            
            if ($request->type === 'directory') {
                $fileManager->createDirectory($fullPath);
            } else {
                $fileManager->writeFile($fullPath, '');
            }

            return redirect()->route('files.index', ['path' => $request->path])->with('success', ucfirst($request->type) . ' created successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Request $request, FileManagerService $fileManager)
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        try {
            $fileManager->delete($request->path);
            return redirect()->route('files.index', ['path' => dirname($request->path)])->with('success', 'Deleted successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function upload(Request $request, FileManagerService $fileManager)
    {
        $request->validate([
            'path' => 'required|string',
            'file' => 'required|file',
        ]);

        try {
            $destination = ($request->path ? $request->path . '/' : '') . $request->file('file')->getClientOriginalName();
            $fileManager->uploadFile($destination, $request->file('file'));
            
            return redirect()->route('files.index', ['path' => $request->path])->with('success', 'File uploaded successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
