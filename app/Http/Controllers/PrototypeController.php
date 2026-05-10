<?php

namespace App\Http\Controllers;

use App\Support\PrototypeData;
use Illuminate\Http\Request;

class PrototypeController extends Controller
{
    public function landing(Request $request)
    {
        $data = PrototypeData::landing();

        return view('pages.landing', $data);
    }

    public function dashboard(Request $request)
    {
        $filters = PrototypeData::parseFilters($request);
        $data = PrototypeData::dashboard($filters);

        return view('pages.dashboard', $data + ['filters' => $filters]);
    }

    public function map(Request $request)
    {
        $filters = PrototypeData::parseFilters($request);
        $data = PrototypeData::map($filters);

        return view('pages.map', $data + ['filters' => $filters]);
    }

    public function reports(Request $request)
    {
        $data = PrototypeData::reports($request->string('q')->toString(), $request->string('category')->toString());

        return view('pages.reports.index', $data);
    }

    public function reportShow(Request $request, string $reportId)
    {
        $data = PrototypeData::reportShow($reportId);

        return view('pages.reports.show', $data);
    }

    public function regionalAnalytics(Request $request)
    {
        $filters = PrototypeData::parseRegionFilters($request);
        $data = PrototypeData::regionalAnalytics($filters);

        return view('pages.regional-analytics', $data + ['filters' => $filters]);
    }

    public function issues(Request $request)
    {
        $data = PrototypeData::issues($request->string('q')->toString(), $request->string('tag')->toString());

        return view('pages.issues.index', $data);
    }

    public function issueShow(Request $request, string $issueId)
    {
        $data = PrototypeData::issueShow($issueId);

        return view('pages.issues.show', $data);
    }
}

