<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;

class ProgramController extends Controller
{
    public function index()
    {
        $featuredPrograms = Program::active()->featured()->get();
        $allPrograms = Program::active()->orderBy('category')->paginate(12);

        return view('programs.index', compact('featuredPrograms', 'allPrograms'));
    }

    public function education()
    {
        $programs = Program::active()
            ->byCategory('pendidikan')
            ->orderBy('name')
            ->paginate(12);

        return view('programs.education', compact('programs'));
    }

    public function social()
    {
        $programs = Program::active()
            ->byCategory('sosial')
            ->orderBy('name')
            ->paginate(12);

        return view('programs.social', compact('programs'));
    }

    public function services()
    {
        $programs = Program::active()
            ->byCategory('layanan')
            ->orderBy('name')
            ->paginate(12);

        return view('programs.services', compact('programs'));
    }

    public function show(Program $program)
    {
        $relatedPrograms = Program::active()
            ->where('category', $program->category)
            ->where('id', '!=', $program->id)
            ->take(3)
            ->get();

        return view('programs.show', compact('program', 'relatedPrograms'));
    }
}
