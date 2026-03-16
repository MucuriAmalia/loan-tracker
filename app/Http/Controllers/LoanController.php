<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\LoanQuestionnaire;
use Illuminate\Support\Facades\Storage;

class LoanController extends Controller
{
    // Show the questionnaire page
    public function showQuestionnaire($id)
    {
        $loan = Loan::findOrFail($id);
        $answers = LoanQuestionnaire::where('loan_id', $id)->first(); // Existing answers
        return view('loans.questionnaire', compact('loan', 'answers'));
    }
    public function defaulters(Request $request)
    {
        // Pagination size
        $perPage = $request->get('perPage', 10);

        // Get unique villages and calculate progress per village
        $villages = Loan::select('village')
            ->groupBy('village')
            ->get()
            ->map(function($village) {
                $totalLoans = Loan::where('village', $village->village)->count();
                $arrearsLoans = Loan::where('village', $village->village)
                                    ->where('arrears_days', '>', 0)
                                    ->count();
                $village->total_loans = $totalLoans;
                $village->arrears_loans = $arrearsLoans;
                $village->progress = $totalLoans > 0 ? round(($arrearsLoans / $totalLoans) * 100) : 0;
                return $village;
            });

        // Paginate manually
        $currentPage = request()->get('page', 1);
        $currentItems = $villages->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $villages->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('loans.defaulters', compact('paginated'));
    }

    // Save section of the questionnaire
    public function saveQuestionnaire(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);

        $questionnaire = LoanQuestionnaire::updateOrCreate(
            ['loan_id' => $id],
            $request->only([
                'business_line', 'business_comment',
                'business_status',
                'collateral_item', 'collateral_status',
                'last_contact_date', 'client_visited', 'client_visited_date',
                'agreement_made', 'agreement_date', 'agreement_description',
                'demand_letter', 'demand_date', 'demand_attachment',
                'client_reprocessed', 'reprocessed_date',
                'manager_comment', 'operations_manager_comment', 'coo_comment'
            ])
        );

        return redirect()->back()->with('success', 'Section saved successfully!');
    }

    public function saveQuestionnaireSection(Request $request, $id)
    {
        // ✅ Validate inputs first
    $request->validate([
        'business_line' => 'required_if:section,business_performance',
        'business_status' => 'required_if:section,business_status',
        'last_contact_date' => 'required_if:section,collection_efforts|date',
        // add more rules for other fields per section
    ]);
        $loan = Loan::findOrFail($id);
        $section = $request->input('section'); // e.g., 'business_performance'

        // Load or create
        $questionnaire = LoanQuestionnaire::firstOrCreate(['loan_id' => $id]);

        switch($section) {
            case 'business_performance':
                $questionnaire->business_line = $request->business_line;
                $questionnaire->business_comment = $request->business_comment;
                break;

            case 'business_status':
                $questionnaire->business_status = $request->business_status;
                break;

            case 'loan_collaterals':
                $questionnaire->collateral_item = $request->collateral_item;
                $questionnaire->collateral_status = $request->collateral_status;
                break;

            case 'collection_efforts':
                $questionnaire->last_contact_date = $request->last_contact_date;
                $questionnaire->client_visited = $request->client_visited;
                $questionnaire->client_visited_date = $request->client_visited_date;
                $questionnaire->agreement_made = $request->agreement_made;
                $questionnaire->agreement_date = $request->agreement_date;
                $questionnaire->agreement_description = $request->agreement_description;
                $questionnaire->demand_letter = $request->demand_letter;
                $questionnaire->reprocessed_date = $request->reprocessed_date;

                // Handle attachment if uploaded
                if($request->hasFile('demand_attachment')) {
                    $file = $request->file('demand_attachment');
                    $path = $file->store('demand_letters', 'public');
                    $questionnaire->demand_attachment = $path;
                }
                break;

            case 'manager_comment':
                $questionnaire->manager_comment = $request->manager_comment;
                break;

            case 'operations_manager_comment':
                $questionnaire->operations_manager_comment = $request->operations_manager_comment;
                break;

            case 'coo_comment':
                $questionnaire->coo_comment = $request->coo_comment;
                break;
        }

        $questionnaire->save();

        return response()->json(['success' => true, 'message' => 'Section saved successfully!']);
    }
       public function villageDetails($village)
        {
            $loans = \App\Models\Loan::where('village', $village)
                        ->select('id','credit_officer_id','account_name')
                        ->orderBy('credit_officer_id')
                        ->get();

            return view('loans.village-details', [
                'village' => $village,
                'loans' => $loans
            ]);
        }

      public function villageLoans($village)
        {
            // Get all loans in this village
            $loans = \App\Models\Loan::where('village', $village)->get();

            return view('loans.village_loans', [
                'village' => $village,
                'loans' => $loans,
            ]);
        }
}