<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class EmailTemplateController extends Controller
{
    public function index()
    {
        $templates = EmailTemplate::orderBy('name')->get();
        return view('admin.email-templates.index', compact('templates'));
    }

    public function edit(EmailTemplate $template)
    {
        return view('admin.email-templates.edit', compact('template'));
    }

    public function update(Request $request, EmailTemplate $template)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'subject'   => 'required|string|max:200',
            'body'      => 'required|string',
            'is_active' => 'boolean',
        ]);

        $template->update($data);

        ActivityLogger::admin('email_template.updated', "Updated email template \"{$template->slug}\"");

        return back()->with('success', 'Template saved.');
    }
}
