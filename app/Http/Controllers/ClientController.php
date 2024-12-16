<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;
use App\Models\Client_profile;
use App\Models\Session;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::paginate(10);
        return view('admin.client.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.client.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientRequest $request)
    {
        $data = $request->validated();
        $c = Client::create($data);
        $c->created_at = $request->created_at;
        $c->save();
        return to_route('admin.client.index')->with('success', __('keywords.client.added'));
    }

    /**
     * Display the specified resource.
     */

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        return view('admin.client.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientRequest $request, Client $client)
    {
        $data = $request->validated();
        $client->update($data);
        $client->created_at = $request->created_at;
        $client->save();
        return to_route('admin.client.index')->with('success', __('keywords.client.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        try {
            $client->delete();
            return to_route('admin.client.index')->with('success', __('keywords.client.deleted'));
        } catch (\Throwable $th) {
            return to_route('admin.client.index')->with('error', __('keywords.not_deleted'));
        }
    }

    function create_profile(Client $client)
    {
        return view('admin.client.profile.create', get_defined_vars());
    }
    function store_profile(Client $client, Request $request)
    {
        // الحصول على البيانات المدخلة في الـ fields
        $fields = $request->input('fields', []);

        // التحقق من وجود profile بنفس الـ client_id و profile_type
        $existingProfile = client_profile::where('client_id', $client->id)
            ->where('profile_type', $request->profile_type)
            ->first();

        // إذا كان الـ profile موجودًا بالفعل
        if ($existingProfile) {
            return redirect()
                ->route('admin.profile.create', $client->id)
                ->with('error', 'الملف موجود')
                ->withInput();
        }

        // تجهيز بيانات الـ profile
        $profileData = [];
        foreach ($fields as $field) {
            $profileData[] = [
                'label' => $field['label'],
                'value' => $field['value'],
            ];
        }

        // تخزين البيانات في قاعدة البيانات
        client_profile::create([
            'client_id' => $client->id,
            'profile_type' => $request->profile_type,
            'profile_data' => json_encode($profileData),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // إعادة التوجيه إلى صفحة عرض العميل مع رسالة نجاح
        return redirect()
            ->route('admin.client.show', $client->id)
            ->with('success', __('keywords.profile_saved_successfully'));
    }
    function edit_profile(Client $client, client_profile $client_profile)
    {
        return view('admin.client.profile.edit', get_defined_vars());
    }
    function update_profile(Client $client, client_profile $client_profile, Request $request)
    {
        $validated = $request->validate([
            'profile_type' => 'required|string|in:pt,diet',
            'fields' => 'required|array',
            'fields.*.label' => 'required|string|max:255',
            'fields.*.value' => 'required|string|max:255',
        ]);
        $client_profile->update([
            'profile_type' => $validated['profile_type'],
            'profile_data' => json_encode($validated['fields']),
        ]);
        return redirect()->route('admin.client.show', $client)->with('success', __('keywords.client.profile_success_updated'));
    }

    function create_session(Client $client)
    {
        $users = User::all();
        return view('admin.client.session.create', get_defined_vars());
    }
    function store_session(Client $client, Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'session_name' => 'required|string|max:255',
            'notes' => 'required|string',
            'session_date' => 'required|date',
        ]);

        // Create the session for the client
        $session = new Session();
        $session->client_id = $client->id;
        $session->doctor_id = $request->doctor_id;
        $session->session_name = $request->session_name;
        $session->notes = $request->notes;
        $session->session_date = $request->session_date;
        $session->save();
        return redirect()
            ->route('admin.client.show', $client->id)
            ->with('success', __('keywords.session_created'));
    }
    function edit_session(Client $client, client_profile $client_profile)
    {
        return view('admin.client.session.edit', get_defined_vars());
    }
    function update_session(Client $client, client_profile $client_profile, Request $request)
    {
    }
    public function destroy_session(Session $session)
    {
        // Check if the session belongs to the client and delete it
        if ($session->client_id == auth()->user()->id) {
            $session->delete();
            return redirect()
                ->route('admin.client.show', $session->client)
                ->with('success', 'Session deleted successfully.');
        }

        return back()->with('error', 'You are not authorized to delete this session.');
    }
}
