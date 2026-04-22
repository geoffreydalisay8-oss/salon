<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        // Passing 'services' to match your @foreach($services as $serv)
        return view('services.index', ['services' => $services]);
    }

    public function store(Request $request)
    {
        Service::create([
            'service_name' => $request->service_name,
            'price' => $request->price,
            'duration' => $request->duration,
            'description' => $request->description
        ]);
        return redirect('/services');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        
        // Passing 'serv' to match your Edit Blade which uses $serv->id
        return view('services.edit', ['serv' => $service]);
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $service->update([
            'service_name' => $request->service_name,
            'price' => $request->price,
            'duration' => $request->duration,
            'description' => $request->description
        ]);
        
        return redirect('/services');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();
        return redirect('/services'); 
    }
}