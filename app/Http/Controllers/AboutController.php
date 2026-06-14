<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        // معلومات المطور
        $developer = [
            'name' => 'Ahmed Eyad',
            'title' => 'Senior Full-Stack Web Developer',
            'experience' => '6+ years',
            'email' => 'ahmedjop501@gmail.com',
            'github' => 'https://github.com/Ahmedeyad7',
            'portfolio' => 'https://ahmedportfolio.free.nf/',
            'projects_count' => 50,
            'skills' => [
                'PHP', 'Laravel', 'React.js', 'JavaScript', 'MySQL', 
                'RESTful APIs', 'Tailwind CSS', 'Git', 'cPanel'
            ],
            'availability' => 'Immediate | Full-Time & Freelance',
            'languages' => 'Arabic (Native) | English (Fluent)',
        ];
        
        // معلومات المشروع
        $project = [
            'name' => 'سلفني',
            'version' => '1.0.0',
            'description' => 'منصة المقايضة الإنسانية لأهل غزة',
            'features' => [
                'نظام مقايضة متكامل بدون استخدام النقود',
                // 'نظام نقاط داخلي للتبادل',
                'نظام توثيق الهوية',
                'نظام رسائل فوري',
                'لوحة تحكم متكاملة للأدمن',
                // 'نظام تقييم المستخدمين',
                'نظام إشعارات',
                'تصميم متجاوب بالكامل',
            ],
            'technologies' => [
                'backend' => ['Laravel 13', 'PHP 8.2', 'MySQL'],
                'frontend' => ['Blade', 'Tailwind CSS', 'Alpine.js', 'JavaScript'],
                'tools' => ['Git', 'Composer', 'NPM', 'cPanel'],
            ],
            'built_by' => 'Ahmed Eyad',
        ];
        
        return view('about', compact('developer', 'project'));
    }
}