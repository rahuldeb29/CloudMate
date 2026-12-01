<?php

namespace App\Http\Controllers;

use App\Mail\AbuseReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

/** Report Abuse page: shows the form for one report type and emails what is sent. Types: config/abuse.php. */
class AbuseReportController extends Controller
{
    public function show(Request $request): View
    {
        $types = config('abuse.types');
        $type = $request->query('type');

        return view('pages.abuse', [
            'types' => $types,
            'type' => is_string($type) && isset($types[$type]) ? $type : array_key_first($types),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $types = config('abuse.types');
        $type = $request->input('type');
        abort_unless(is_string($type) && isset($types[$type]), 422);

        $back = redirect()->to(route('abuse', ['type' => $type]) . '#report');

        // Hidden field that people never see: only bots fill it in.
        if ($request->filled('website')) {
            return $back->with('abuse', 'sent');
        }

        $rules = ['name' => 'required|string|max:120', 'email' => 'required|email|max:190', 'signature' => 'required|string|max:120', 'confirm' => 'accepted'];
        $labels = ['name' => 'full name', 'signature' => 'signature', 'confirm' => 'confirmation'];
        foreach ($types[$type]['fields'] as [$field, $label, $kind]) {
            $rules[$field] = 'required|string|max:' . ($kind === 'area' ? 10000 : 250);
            $labels[$field] = lcfirst($label);
        }

        $validator = validator($request->all(), $rules, ['confirm.accepted' => 'Tick the box to confirm your report.'], $labels);
        if ($validator->fails()) {
            return $back->withErrors($validator)->withInput();
        }
        $data = $validator->validated();

        // On a live server, "log" and "array" would drop the report while telling the visitor it was sent.
        if (app()->isProduction() && in_array(config('mail.default'), ['log', 'array'], true)) {
            report('Report Abuse: no mail server is configured, so a report could not be sent.');

            return $back->with('abuse', 'failed')->withInput();
        }

        $lines = ['Full name' => $data['name'], 'Email' => $data['email']];
        foreach ($types[$type]['fields'] as [$field, $label]) {
            $lines[$label] = $data[$field];
        }
        $lines['Signature'] = $data['signature'];

        try {
            Mail::to(config('abuse.to'))->send(new AbuseReport($types[$type]['name'], $lines, $data['email']));
        } catch (Throwable $error) {
            report($error);

            return $back->with('abuse', 'failed')->withInput();
        }

        return $back->with('abuse', 'sent');
    }
}
