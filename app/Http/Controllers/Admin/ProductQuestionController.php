<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductQuestion;
use Illuminate\Http\Request;

class ProductQuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductQuestion::with('product')->latest();

        if ($request->filled('status')) {
            if ($request->status === 'answered') {
                $query->whereNotNull('answer');
            } elseif ($request->status === 'unanswered') {
                $query->whereNull('answer');
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('question', 'like', "%{$search}%")
                  ->orWhereHas('product', function ($p) use ($search) {
                      $p->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $questions = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => ProductQuestion::count(),
            'answered' => ProductQuestion::whereNotNull('answer')->count(),
            'unanswered' => ProductQuestion::whereNull('answer')->count(),
        ];

        return view('admin.questions.index', compact('questions', 'stats'));
    }

    public function answer(Request $request, ProductQuestion $question)
    {
        $validated = $request->validate([
            'answer' => 'required|string',
            'is_approved' => 'boolean',
        ]);

        $question->update([
            'answer' => $validated['answer'],
            'is_approved' => $request->has('is_approved'),
            'answered_at' => now(),
        ]);

        return back()->with('success', 'Question answered successfully.');
    }

    public function toggleApproval(ProductQuestion $question)
    {
        $question->update([
            'is_approved' => !$question->is_approved
        ]);

        $status = $question->is_approved ? 'approved' : 'hidden';
        return back()->with('success', "Question #{$question->id} has been {$status}.");
    }

    public function destroy(ProductQuestion $question)
    {
        $question->delete();
        return back()->with('success', 'Question permanently deleted.');
    }
}
