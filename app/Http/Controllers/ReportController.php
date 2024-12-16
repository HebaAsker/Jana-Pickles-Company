<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Models\Client;
use App\Models\Report;

class ReportController extends Controller
{
    public function create(Client $client)
    {
        return view('admin.client.report.create', compact('client'));
    }

    public function store(StoreReportRequest $request, Client $client)
    {
        $data = $request->validated();
        $data['client_id'] = $client->id;
        Report::create($data);

        return to_route('admin.client.show', $client->id)->with('success', __('keywords.client.report_success_created'));
    }

    public function edit(Report $report)
    {
        return view('admin.client.report.edit', compact('report'));
    }

    public function update(StoreReportRequest $request, Report $report)
    {
        $data = $request->validated();
        $report->update($data);

        return to_route('admin.client.show', $report->client_id)->with('success', __('keywords.client.report_success_updated'));
    }
}
