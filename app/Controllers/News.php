<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Controller;

class News extends Controller
{
    public function index()
    {
        $model = new NewsModel();
        $data['news'] = $model->findAll();

        return view('news/index', $data);
    }

    public function show($slug = null)
    {
        $model = new NewsModel();
        $data['news_item'] = $model->where(['slug' => $slug])->first();

        if (empty($data['news_item'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Cannot find the news item: ' . $slug);
        }

        return view('news/view', $data);
    }
    public function create()
{
    helper('form');

    if (! $this->request->is('post')) {
        return view('templates/header', ['title' => 'Create a news item'])
            . view('news/create')
            . view('templates/footer');
    }

    $post = $this->request->getPost(['title', 'body']);

    if (! $this->validateData($post, [
        'title' => 'required|max_length[255]|min_length[3]',
        'body'  => 'required|max_length[5000]|min_length[10]',
    ])) {
        return view('templates/header', ['title' => 'Create a news item'])
            . view('news/create')
            . view('templates/footer');
    }

    $model = model(NewsModel::class);
    $model->save([
        'title' => $post['title'],
        'slug'  => url_title($post['title'], '-', true),
        'body'  => $post['body'],
    ]);

    return redirect()->to('/news');
}

}




