<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Price;
use App\Models\Category;
use App\Models\Requirement;
use Illuminate\Http\Request;
use \Cviebrock\EloquentSluggable\Services\SlugService;


class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Course::with('user')->where('instructor_id', auth()->user()->id)->get();
        return view('course.index',[
            'user' => $user
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $subcategories = Category::with('parent')->whereNotNull('parent_id')->get();
        $prices = Price::all();
        return view('course.create', [
            'prices' => $prices,
            'subcategories' => $subcategories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->contents);
        $validateDataCourse = $request->validate([
            'title' => 'required|string|max:80',
            'sub_title' => 'required|string|max:120',
            'description' => 'required|string|min:200',
            'language' => 'required',
            'level' => 'required',
            'category_id' => 'required',
            'price_id' => 'required',          
            'discount' => 'nullable',          
            'course_img' => 'required|image|file|max:10240',        
        ]);
        $validateDataCourse["slug"] = SlugService::createSlug(Course::class, 'slug', $request->title);
        $validateDataCourse["instructor_id"] = auth()->user()->id;

        $validateDataRequirement = $request->validate([
            'requirements' => 'required|array',
            'requirements.*' => 'required|max:50',
        ], [
            'requirements.*.required' => 'The requirements field is required.',
        ]);
        $validateDataContent = $request->validate([
            'contents' => 'required|array',
            'contents.*.content_title' => 'required|max:50',
            'contents.*.content' => 'required|file|mimetypes:video/mp4',
        ], [
            'contents.*.content_title.required' => 'The Title field is required.',
            'contents.*.content.required' => 'The Content field is required.',
        ]);

        $file = $request->course_img;
        $folder = "img/courseImg/";
        $nama_file = rand(100, 10000)."-".$file->getClientOriginalName();
        $validateDataCourse["course_img"] = $file->move($folder, $nama_file);
        $course = Course::create($validateDataCourse);

        $requirements = [];
        foreach ($validateDataRequirement['requirements'] as $requirement) {
            $requirements[] =  ['requirement' => $requirement];
        }
        $course->requirements()->createMany($requirements);
    
        $contents = [];
        foreach ($validateDataContent['contents'] as $content) {
            $contents[] = [
                'content_title' => $content['content_title'], 
                'content' => $content['content']->store('courseVideo'),
            ];
        }
        $course->contents()->createMany($contents);
        
        return redirect()->back()->with('success', 'Successfuly Create A Course');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Course $course)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Course $course)
    {
        $subcategories = Category::with('parent')->whereNotNull('parent_id')->get();
        $prices = Price::all();
        return view('course.edit', [
            'course' => $course->load('requirements', 'contents'),
            'prices' => $prices,
            'subcategories' => $subcategories
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Course $course)
    {
        $validateDataCourse = $request->validate([
            'title' => 'required|string|max:80',
            'sub_title' => 'required|string|max:120',
            'description' => 'required|string|min:200',
            'language' => 'required',
            'level' => 'required',
            'category_id' => 'required',
            'price_id' => 'required',    
            'discount' => 'nullable',                
            'course_img' => 'image|file|max:10240',        
        ]);

        $validateDataRequirement = $request->validate([
            'requirements' => 'required|array',
            'requirements.*' => 'required|max:50',
        ], [
            'requirements.*.required' => 'The requirements field is required.',
        ]);

        $validateDataContent = $request->validate([
            'contents' => 'array',
            'contents.*.content_title' => 'max:50',
            'contents.*.content' => 'file|mimetypes:video/mp4',
        ], [
            'contents.*.content_title.required' => 'The Title field is required.',
            'contents.*.content.required' => 'The Content field is required.',
        ]);

        $file = $request->course_img;
        if ($file) {
            unlink($file);
            $folder = "img/courseImg/";
            $nama_file = rand(100, 10000)."-".$file->getClientOriginalName();
            $validateDataCourse["course_img"] = $file->move($folder, $nama_file);
        }
        Course::where('id', $course->id)->update($validateDataCourse);

        $course = Course::findOrFail($course->id);
        $requirements = [];
        foreach ($validateDataRequirement['requirements'] as $requirement) {
            $requirements[] =  ['requirement' => $requirement];
        }
        $course->requirements()->delete();
        $course->requirements()->createMany($requirements);

        if ($request->contents) {
            $contents = [];
            foreach ($validateDataContent['contents'] as $content) {
                $contents[] = [
                    'content_title' => $content['content_title'], 
                    'content' => $content['content']->store('courseVideo'),
                ];
            }
            $course->contents()->createMany($contents);
        }

        return redirect()->back()->with('success', 'Successfuly Update A Course');

        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
