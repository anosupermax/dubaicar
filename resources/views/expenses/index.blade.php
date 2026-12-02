@extends('layouts.app')
@section('title','Expenses')
@section('content')
<div class="flex items-center mb-4"><h1 class="text-xl font-black">🧾 Expenses</h1><span class="ml-3 text-sm">This month: <b class="text-red-600">₦{{ number_format($monthTotal/100,2) }}</b></span></div>
<div class="card mb-4"><p class="font-bold mb-2">Record Expense</p>
<form method="POST" action="{{ route('expenses.store') }}" class="grid md:grid-cols-3 gap-2">@csrf
<input type="date" name="expense_date" value="{{ date('Y-m-d') }}" class="input" required><input name="category" class="input" placeholder="Category *" required><input name="amount" type="number" step="0.01" class="input" placeholder="Amount ₦ *" required>
<input name="payment_method" class="input" placeholder="Cash/Transfer/POS"><input name="reference" class="input" placeholder="Reference"><textarea name="description" class="input md:col-span-3" placeholder="Description *" required></textarea>
<button class="btn bg-red-600 text-white md:col-span-3">Save Expense</button></form></div>
<div class="card !p-0 overflow-x-auto"><table class="tbl w-full"><tr><th>Date</th><th>Category</th><th>Description</th><th>Amount</th><th>Method</th></tr>
@forelse($expenses as $e)<tr><td>{{ $e->expense_date }}</td><td>{{ $e->category }}</td><td>{{ \Str::limit($e->description,60) }}</td><td class="font-bold text-red-600">₦{{ number_format($e->amount_kobo/100,2) }}</td><td>{{ $e->payment_method }}</td></tr>
@empty<tr><td colspan="5" class="text-center text-slate-500 py-4">No expenses.</td></tr>@endforelse
</table></div><div class="mt-4">{{ $expenses->links() }}</div>
@endsection
