<?php

declare(strict_types=1);

namespace App\Controllers\Manage;

use App\Core\Config;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Core\View;
use App\Repositories\CategoryRepository;
use App\Services\Slugger;

final class CategoryController
{
    public function index(): string
    {
        return View::render('manage/categories', [
            'title' => 'Рубрики — ' . Config::get('name'),
            'nav' => 'manage:categories',
            'wide' => true,
            'categories' => CategoryRepository::withCounts(),
            'icons' => Config::get('category_icons'),
        ]);
    }

    public function store(): never
    {
        [$data, $error] = $this->validate(null);
        if ($error !== null) {
            Session::keepForm(['category' => $error], [
                'name' => Request::input('name'),
                'slug' => Request::input('slug'),
                'icon' => Request::input('icon'),
                'position' => Request::input('position'),
            ]);
            redirect('/manage/categories', [], 'new-category');
        }
        CategoryRepository::create($data);
        flash('success', 'Рубрика «' . $data['name'] . '» добавлена');
        redirect('/manage/categories');
    }

    public function update(int $id): never
    {
        CategoryRepository::find($id) ?? throw new HttpException(404);
        [$data, $error] = $this->validate($id);
        if ($error !== null) {
            flash('error', 'Рубрика не сохранена. ' . $error);
            redirect('/manage/categories');
        }
        CategoryRepository::update($id, $data);
        flash('success', 'Рубрика «' . $data['name'] . '» сохранена');
        redirect('/manage/categories');
    }

    public function destroy(int $id): never
    {
        $category = CategoryRepository::find($id) ?? throw new HttpException(404);
        $count = CategoryRepository::postsCount($id);
        if ($count > 0) {
            flash('error', 'В рубрике «' . $category['name'] . '» ' . $count . ' '
                . plural($count, 'материал', 'материала', 'материалов') . '. Перенесите их в другую рубрику, затем удалите эту');
            redirect('/manage/categories');
        }
        CategoryRepository::delete($id);
        flash('success', 'Рубрика «' . $category['name'] . '» удалена');
        redirect('/manage/categories');
    }

    private function validate(?int $id): array
    {
        $name = (string) preg_replace('/\s+/u', ' ', Request::input('name'));
        $slug = mb_strtolower(Request::input('slug'));
        $icon = Request::input('icon');
        $position = (int) Request::input('position', '0');
        if ($slug === '') {
            $slug = Slugger::slug($name, 60);
        }

        $error = match (true) {
            mb_strlen($name) < 2 || mb_strlen($name) > 40 => 'Название должно быть длиной от 2 до 40 знаков',
            preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug) !== 1 || strlen($slug) > 60
                => 'Адрес может состоять из латинских букв, цифр и дефисов, до 60 знаков',
            CategoryRepository::slugTaken($slug, $id) => 'Адрес «' . $slug . '» уже занят другой рубрикой',
            !isset(Config::get('category_icons')[$icon]) => 'Выберите значок из списка',
            $position < 0 || $position > 999 => 'Порядок — число от 0 до 999',
            default => null,
        };
        return [['slug' => $slug, 'name' => $name, 'icon' => $icon, 'position' => $position], $error];
    }
}
