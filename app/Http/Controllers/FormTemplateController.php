<?php

namespace App\Http\Controllers;

use App\Models\FormTemplate;
use Illuminate\Http\Request;

class FormTemplateController extends Controller
{
    public function index()
    {
        return response()->json(FormTemplate::where('is_active', true)->get());
    }

    public function show(string $formId)
    {
        $template = FormTemplate::where('form_id', $formId)
            ->where('is_active', true)
            ->orderByDesc('version')
            ->firstOrFail();

        return response()->json($template);
    }

    public function store(Request $request)
    {
        $request->validate([
            'form_id' => 'required|string|unique:form_templates',
            'version' => 'required|integer',
            'title'   => 'required|string',
            'schema'  => 'required|array',
        ]);

        $template = FormTemplate::create($request->all());
        return response()->json($template, 201);
    }
}
