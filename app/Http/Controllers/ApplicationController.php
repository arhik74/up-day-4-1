<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Course;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function create()
    {
        $courses = Course::all();
        return view('applications.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id'      => 'required|exists:courses,id',
            'start_date'     => 'required|date|after_or_equal:today',
            'payment_method' => 'required|in:Банковская карта,Онлайн-платёж,Счёт по реквизитам',
        ], [
            'start_date.after_or_equal' => 'Дата старта не может быть в прошлом.',
        ]);

        Application::create([
            'user_id'        => $request->user()->id,
            'course_id'      => $data['course_id'],
            'start_date'     => $data['start_date'],
            'payment_method' => $data['payment_method'],
            'status'         => 'Новая',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Заявка отправлена на согласование администратору.');
    }
}