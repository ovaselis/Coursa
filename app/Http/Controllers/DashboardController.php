<?php

namespace App\Http\Controllers;
use App\Models\Task;
use App\Models\Assessment;
use App\Models\ScheduledLecture;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        //Validates the selected date
        $request->validate([
            'date' => 'nullable|date_format:Y-m-d',
        ]);

        //Gets the selected date, else uses todays date
        $selectedDate = Carbon::parse(
            $request->input('date', today()->toDateString())
        );

        //Gets all authenticated users course ids
        $courseIds = auth()->user()->courses()->pluck('id');

        //Gets scheduled lectures for the selected date
        $dailyLectures = ScheduledLecture::whereIn('course_id', $courseIds)
            ->whereDate('date', $selectedDate)
            ->orderBy('time_from')
            ->get();

        //Gets tasks for the selected date
        $dailyTasks = Task::whereIn('course_id', $courseIds)
            ->whereDate('deadline', $selectedDate)
            ->orderBy('deadline')
            ->get();

        //Gets assessments for the selected date
        $dailyAssessments = Assessment::whereIn('course_id', $courseIds)
            ->whereDate('date', $selectedDate)
            ->get();    

        //Gets incomplete tasks belonging to the users courses
        $upcomingTasks = Task::whereIn('course_id', $courseIds)
            ->where('is_completed', false)
            ->where('deadline', '>=', today())
            ->orderBy('deadline')
            ->limit(3)
            ->get();   

        //Gets assessments belonging to the users courses
        $upcomingAssessments = Assessment::whereIn('course_id', $courseIds)
            ->whereDate('date', '>=', today())
            ->orderBy('date')
            ->limit(3)
            ->get();   

        return view('dashboard', compact(
            'selectedDate',
            'dailyLectures',
            'dailyTasks',
            'dailyAssessments',
            'upcomingTasks',
            'upcomingAssessments'
        ));
    }

}
