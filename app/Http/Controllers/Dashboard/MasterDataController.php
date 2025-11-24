<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterDataRequest;
use App\Models\MasterData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MasterDataController extends Controller
{
    /**
     * Display a listing of master data by key
     */
    public function index(Request $request, $key)
    {
        if ($redirect = checkPermission('master-data.view')) {
            return $redirect;
        }

        $query = MasterData::where('key', $key);

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('value', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        // Date from filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Date to filter
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $items = $query->latest()->paginate(20)->appends($request->query());

        return view('dashboard.master-data.index', compact('items', 'key'));
    }

    /**
     * Show the form for creating a new master data item
     */
    public function create($key)
    {
        if ($redirect = checkPermission('master-data.create')) {
            return $redirect;
        }

        return view('dashboard.master-data.create', compact('key'));
    }

    /**
     * Store a newly created master data item
     */
    public function store(MasterDataRequest $request, $key)
    {
        if ($redirect = checkPermission('master-data.create')) {
            return $redirect;
        }

        return $this->saveMasterData($request, $key);
    }

    /**
     * Display the specified master data item
     */
    public function show($key, MasterData $masterData)
    {
        if ($redirect = checkPermission('master-data.view')) {
            return $redirect;
        }

        // Ensure this is the correct key
        if ($masterData->key !== $key) {
            return redirect()->route('dashboard.master-data.index', $key)
                ->with('error', __('Item not found'));
        }

        return view('dashboard.master-data.show', compact('masterData', 'key'));
    }

    /**
     * Show the form for editing the specified master data item
     */
    public function edit($key, MasterData $masterData)
    {
        if ($redirect = checkPermission('master-data.edit')) {
            return $redirect;
        }

        // Ensure this is the correct key
        if ($masterData->key !== $key) {
            return redirect()->route('dashboard.master-data.index', $key)
                ->with('error', __('Item not found'));
        }

        return view('dashboard.master-data.create', compact('masterData', 'key'));
    }

    /**
     * Update the specified master data item
     */
    public function update(MasterDataRequest $request, $key, MasterData $masterData)
    {
        if ($redirect = checkPermission('master-data.edit')) {
            return $redirect;
        }

        // Ensure this is the correct key
        if ($masterData->key !== $key) {
            return redirect()->route('dashboard.master-data.index', $key)
                ->with('error', __('Item not found'));
        }

        return $this->saveMasterData($request, $key, $masterData);
    }

    /**
     * Save master data (used by both store and update)
     */
    protected function saveMasterData(MasterDataRequest $request, $key, ?MasterData $masterData = null)
    {
        $validated = $request->validated();
        $isUpdate = $masterData !== null;
        $isPartners = $key === 'partners';

        // For partners, only handle image
        if ($isPartners) {
            $data = [
                'name' => null,
                'description' => null,
                'is_active' => true, // Always active for partners
            ];
        } else {
            $data = [
                'name' => $validated['name'] ?? null,
                'description' => $validated['description'] ?? null,
                'is_active' => $request->has('is_active') ? true : false,
            ];
        }

        // Handle image upload if provided
        $fileData = null;
        if ($request->hasFile('image')) {
            // Create directory if it doesn't exist
            $directory = "img/master-data/{$key}";
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }

            // Delete old image if updating
            if ($isUpdate && $masterData->value && Storage::disk('public')->exists($masterData->value)) {
                Storage::disk('public')->delete($masterData->value);
            }

            // Delete old file records if updating
            if ($isUpdate) {
                $masterData->files()->where('type', 'image')->delete();
            }

            // Upload new image
            $imagePath = $request->file('image')->store($directory, 'public');
            $data['value'] = $imagePath;

            // For partners, use image filename as name
            if ($isPartners) {
                $originalName = pathinfo($request->file('image')->getClientOriginalName(), PATHINFO_FILENAME);
                $data['name'] = $originalName;
            }

            // Prepare file record data
            $fileData = [
                'type' => 'image',
                'path' => $imagePath,
                'disk' => 'public',
                'original_name' => $request->file('image')->getClientOriginalName(),
                'uploaded_by' => Auth::id(),
                'meta' => [
                    'size' => $request->file('image')->getSize(),
                    'mime_type' => $request->file('image')->getMimeType(),
                    'extension' => $request->file('image')->getClientOriginalExtension(),
                ],
            ];
        } else {
            // If no new image
            if ($isUpdate) {
                // Keep existing value or update if provided
                if (!$isPartners && $request->filled('value')) {
                    $data['value'] = $validated['value'] ?? null;
                }
                // Otherwise keep the existing value (don't set it in $data)
            } else {
                // For create, set value if provided (only for non-partners)
                if (!$isPartners && $request->filled('value')) {
                    $data['value'] = $validated['value'] ?? null;
                }
            }
        }

        // Set key for new records
        if (!$isUpdate) {
            $data['key'] = $key;
        }

        // Save the master data
        if ($isUpdate) {
            $masterData->update($data);
            $savedMasterData = $masterData;
        } else {
            $savedMasterData = MasterData::create($data);
        }

        // Attach file record if image was uploaded
        if ($fileData !== null) {
            $savedMasterData->files()->create($fileData);
        }

        $message = $isUpdate ? __('Item updated successfully') : __('Item created successfully');
        return redirect()->route('dashboard.master-data.index', $key)
            ->with('success', $message);
    }

    /**
     * Remove the specified master data item
     */
    public function destroy($key, MasterData $masterData)
    {
        if ($redirect = checkPermission('master-data.delete')) {
            return $redirect;
        }

        // Ensure this is the correct key
        if ($masterData->key !== $key) {
            return redirect()->route('dashboard.master-data.index', $key)
                ->with('error', __('Item not found'));
        }

        // Delete image if exists
        if ($masterData->value && Storage::disk('public')->exists($masterData->value)) {
            Storage::disk('public')->delete($masterData->value);
        }

        // Delete all associated files
        foreach ($masterData->files as $file) {
            if (Storage::disk($file->disk ?: 'public')->exists($file->path)) {
                Storage::disk($file->disk ?: 'public')->delete($file->path);
            }
        }
        $masterData->files()->delete();

        $masterData->delete();

        return redirect()->route('dashboard.master-data.index', $key)
            ->with('success', __('Item deleted successfully'));
    }
}
