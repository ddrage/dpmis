<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConceptController extends Controller
{


public function fetchOne($id)
{
    // $concept = DB::table('concept_proposals')
    //     ->where('concept_id', $id)
    //     ->first();

    // if ($concept) {
    //     return response()->json($concept, 200);
    // } else {
    //     return response()->json(['message' => 'Concept not found'], 404);
    // }

$result = DB::select("
    SELECT
        c.*,
        cp.*,
        u.name,
        u.email,
        be.*
    FROM concept_proposals c
    LEFT JOIN call_proposals cp ON c.call_id = cp.call_id
    LEFT JOIN users u ON c.user_id = u.id
    LEFT JOIN (
        SELECT *
        FROM budgetary_estimates
        WHERE concept_id = ?
        LIMIT 1
    ) be ON c.concept_id = be.concept_id
    WHERE c.concept_id = ?
", $id);


}

public static function save(Request $request)
{


    if (array_key_first($request->all()) == 'project') {
         // Destructure request array
        $project = $request['project'];
        $concept = $request['project']['concept'];
        $conceptId = $concept['concept_id'];
        $users = $concept['user'];
        try {
            // 🔁 Start a database transaction
            DB::beginTransaction();

            $userEmail = $concept['user']['email'] ?? null;
            $userId = null;

            if ($userEmail) {
                // Check if user exists
                $user = DB::table('users')
                    ->select('id')
                    ->where('email', $userEmail)
                    ->first();

                if ($user) {
                    $userId = $user->id;
                } else {
                    // Insert new user
                    $userId = DB::table('users')->insertGetId([
                        'name'  => $concept['user']['name'] ?? '',
                        'email' => $userEmail,
                    ]);
                }
            }

            // Insert call proposals
            $call_proposal = $project['call_proposal'];

            DB::table('call_proposals')->insertOrIgnore([
                'call_id' => $call_proposal['call_id'],
                'call_name' => $call_proposal['call_name'],
            ]);

            // Insert concept
            DB::table('concept_proposals')->insert([
                'concept_id' => $concept['concept_id'],
                'reference_id' => $concept['reference_id'],
                'proposal_code' => $concept['proposal_code'],
                'public_title' => $concept['public_title'],
                'descriptive_summary' => $concept['descriptive_summary'],
                'overall_summary' => $concept['overall_summary'],
                'principal_research' => $concept['principal_research'],
                'date_submitted' => $concept['date_submitted'],
                'start_date' => $concept['start_date'],
                'end_date' => $concept['end_date'],
                'proposal_type' => $concept['proposal_type'],
                'proposal_classification' => $concept['proposal_classification'],
                'program_type' => $concept['program_type'],
                'program_area' => $concept['program_area'],
                'type_of_project' => $concept['type_of_project'],
                'user_id' => $userId,
                'call_id' => $call_proposal['call_id'],
            ]);

            // Insert DOST pillars
            foreach ($project['dostpillars'] as $pillar) {
                DB::table('dost_pillars')->insertOrIgnore([
                    'pillars_id' => $pillar['pillars_id'],
                    'pillars_title' => $pillar['pillars_title'],
                    'concept_id' => $conceptId,
                ]);
            }

            // Priority areas
            foreach ($project['priority_areas'] as $area) {
                DB::table('priority_areas')->insertOrIgnore([
                    'pareas_id' => $area['pareas_id'],
                    'pareas_title' => $area['pareas_title'],
                    'concept_id' => $conceptId,
                ]);
            }

            // Cooperating agencies
            foreach ($project['cooperating_agency'] as $agency) {
                DB::table('cooperating_agencies')->insertOrIgnore([
                    'agency_id' => $agency['agency_id'],
                    'name' => $agency['name'],
                    'acronym' => $agency['acronym'],
                    'concept_id' => $conceptId
                ]);
            }

            // Sites
            foreach ($project['sites'] as $site) {
                DB::table('sites')->insertOrIgnore([
                    'concept_id' => $conceptId,
                    'site_id' => $site['site_id'],
                    'municipality_id' => $site['municipality_id'],
                    'municipality' => $site['municipality'],
                    'province_id' => $site['province_id'],
                    'province' => $site['province'],
                    'region_id' => $site['region_id'],
                    'region' => $site['region'],
                    'barangay_id' => $site['barangay_id'],
                    'barangay' => $site['barangay'],
                    'country_id' => $site['country_id'],
                    'country' => $site['country']
                ]);
            }

            // Estimated budgetaries
            foreach ($project['estimated_budgetary']['rows'] as $budgetary) {
                DB::table('budgetary_estimates')->insertOrIgnore([
                    'concept_id' => $conceptId,
                    'concept_lib' => $budgetary['concept_lib'],
                    'year' => $budgetary['year'],
                    'amount' => $budgetary['amount'],
                    'created' => !empty($budgetary['created'])
                        ? date('Y-m-d H:i:s', strtotime($budgetary['created']))
                        : now(),
                ]);
            }

            // ✅ Commit transaction if everything succeeds
            DB::commit();

            return response()->json(['message' => 'Project Concept Proposal saved'], 200);

        } catch (\Exception $e) {
            // 🔁 Rollback all changes on failure
            DB::rollBack();

            // ❌ Do NOT return raw exception (security risk + invalid JSON)
            // Log it if needed: \Log::error($e);
            return response()->json(['message' => 'Project Concept Proposal not saved', 'error' => 'An internal error occurred.'], 500);
        }
    }else{

        // Destructure request array
        $program = $request['program'];
        $components = $request['components'];
        $concept = $request['program']['concept'];
        $conceptId = $concept['concept_id'];
        $users = $concept['user'];
        try {
            // 🔁 Start a database transaction
            DB::beginTransaction();

            $userEmail = $concept['user']['email'] ?? null;
            $userId = null;

            if ($userEmail) {
                // Check if user exists
                $user = DB::table('users')
                    ->select('id')
                    ->where('email', $userEmail)
                    ->first();

                if ($user) {
                    $userId = $user->id;
                } else {
                    // Insert new user
                    $userId = DB::table('users')->insertGetId([
                        'name'  => $concept['user']['name'] ?? '',
                        'email' => $userEmail,
                    ]);
                }
            }

            // Insert call proposals
            $call_proposal = $program['call_proposal'];

            DB::table('call_proposals')->insertOrIgnore([
                'call_id' => $call_proposal['call_id'],
                'call_name' => $call_proposal['call_name'],
            ]);

            // Insert concept
            DB::table('concept_proposals')->insert([
                'concept_id' => $concept['concept_id'],
                'reference_id' => $concept['reference_id'],
                'proposal_code' => $concept['proposal_code'],
                'public_title' => $concept['public_title'],
                'descriptive_summary' => $concept['descriptive_summary'],
                'overall_summary' => $concept['overall_summary'],
                'principal_research' => $concept['principal_research'],
                'date_submitted' => $concept['date_submitted'],
                'start_date' => $concept['start_date'],
                'end_date' => $concept['end_date'],
                'proposal_type' => $concept['proposal_type'],
                'proposal_classification' => $concept['proposal_classification'],
                'program_type' => $concept['program_type'],
                'program_area' => $concept['program_area'],
                'type_of_project' => $concept['type_of_project'],
                'user_id' => $userId,
                'call_id' => $call_proposal['call_id'],
            ]);

            // Insert DOST pillars
            foreach ($program['dostpillars'] as $pillar) {
                DB::table('dost_pillars')->insertOrIgnore([
                    'pillars_id' => $pillar['pillars_id'],
                    'pillars_title' => $pillar['pillars_title'],
                    'concept_id' => $conceptId,
                ]);
            }

            // Priority areas
            foreach ($program['priority_areas'] as $area) {
                DB::table('priority_areas')->insertOrIgnore([
                    'pareas_id' => $area['pareas_id'],
                    'pareas_title' => $area['pareas_title'],
                    'concept_id' => $conceptId,
                ]);
            }

            // Cooperating agencies
            foreach ($program['cooperating_agency'] as $agency) {
                DB::table('cooperating_agencies')->insertOrIgnore([
                    'agency_id' => $agency['agency_id'],
                    'name' => $agency['name'],
                    'acronym' => $agency['acronym'],
                    'concept_id' => $conceptId
                ]);
            }

            // Sites
            foreach ($program['sites'] as $site) {
                DB::table('sites')->insertOrIgnore([
                    'concept_id' => $conceptId,
                    'site_id' => $site['site_id'],
                    'municipality_id' => $site['municipality_id'],
                    'municipality' => $site['municipality'],
                    'province_id' => $site['province_id'],
                    'province' => $site['province'],
                    'region_id' => $site['region_id'],
                    'region' => $site['region'],
                    'barangay_id' => $site['barangay_id'],
                    'barangay' => $site['barangay'],
                    'country_id' => $site['country_id'],
                    'country' => $site['country']
                ]);
            }

            // Estimated budgetaries
            foreach ($program['estimated_budgetary']['rows'] as $budgetary) {
                DB::table('budgetary_estimates')->insertOrIgnore([
                    'concept_id' => $conceptId,
                    'concept_lib' => $budgetary['concept_lib'],
                    'year' => $budgetary['year'],
                    'amount' => $budgetary['amount'],
                    'created' => !empty($budgetary['created'])
                        ? date('Y-m-d H:i:s', strtotime($budgetary['created']))
                        : now(),
                ]);
            }

            //components

            foreach ($components as $component) {
               // Insert concept
                // return $components;
                DB::table('concept_proposals')->insert([
                    'concept_id' => $component['concept']['concept_id'],
                    'reference_id' => $component['concept']['reference_id'],
                    'proposal_code' => $component['concept']['proposal_code'],
                    'public_title' => $component['concept']['public_title'],
                    'descriptive_summary' => $component['concept']['descriptive_summary'],
                    'overall_summary' => $component['concept']['overall_summary'],
                    'principal_research' => $component['concept']['principal_research'],
                    'date_submitted' => $component['concept']['date_submitted'],
                    'start_date' => $component['concept']['start_date'],
                    'end_date' => $component['concept']['end_date'],
                    'proposal_type' => $component['concept']['proposal_type'],
                    'proposal_classification' => $component['concept']['proposal_classification'],
                    'program_type' => $component['concept']['program_type'],
                    'program_area' => $component['concept']['program_area'],
                    'type_of_project' => $component['concept']['type_of_project'],
                    'user_id' => $userId,
                    'call_id' => $call_proposal['call_id'],
                ]);
            }

            // ✅ Commit transaction if everything succeeds
            DB::commit();

            return response()->json(['message' => 'program Concept Proposal saved'], 200);

        } catch (\Exception $e) {
            // 🔁 Rollback all changes on failure
            DB::rollBack();

            // return $e;

            // ❌ Do NOT return raw exception (security risk + invalid JSON)
            // Log it if needed: \Log::error($e);
            return response()->json(['message' => 'program Concept Proposal not saved', 'error' => 'An internal error occurred.'], 500);
        }

    }

    // Handle case where top-level key is not 'project'
    return response()->json(['message' => 'Invalid request format'], 400);
}


}
