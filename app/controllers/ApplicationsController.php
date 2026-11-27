<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Application;
use App\Models\Course;

class ApplicationsController extends Controller {
    public function create(int $courseId): void {
        $course = Course::find($courseId);

        if ($course === null) {
            $this->abortNotFound('Курс не найден — Fluent');
        }

        $this->view('applications/create', [
            'title' => 'Запись на курс — Fluent',
            'course' => $course,
            'user' => Auth::user(),
        ]);
    }

    public function store(int $courseId): void {
        $this->verifyCsrf();

        $course = Course::find($courseId);

        if ($course === null) {
            $this->abortNotFound('Курс не найден — Fluent');
        }

        $user = Auth::user();

        $phone = $this->input($_POST, 'phone');
        $comment = $this->input($_POST, 'comment');

        $errors = [];

        if ($user !== null) {
            $name = $user['name'];
            $email = $user['email'];
        } else {
            $name = $this->input($_POST, 'name');
            $email = $this->input($_POST, 'email');

            if ($name === '') {
                $errors[] = 'Введите имя.';
            } elseif (mb_strlen($name) > 255) {
                $errors[] = 'Имя не должно превышать 255 символов.';
            }

            if ($email === '') {
                $errors[] = 'Введите email.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Введите корректный email.';
            } elseif (mb_strlen($email) > 255) {
                $errors[] = 'Email не должен превышать 255 символов.';
            }
        }

        if ($phone === '') {
            $errors[] = 'Введите номер телефона.';
        } else {
            $normalizedPhone = $this->normalizePhone($phone);

            if ($normalizedPhone === null) {
                $errors[] = 'Введите корректный номер телефона в формате +7 (900) 000-00-00.';
            } else {
                $phone = $normalizedPhone;
            }
        }

        if (mb_strlen($comment) > 5000) {
            $errors[] = 'Комментарий не должен превышать 5000 символов.';
        }

        if ($errors !== []) {
            $this->view('applications/create', [
                'title' => 'Запись на курс — Fluent',
                'course' => $course,
                'user' => $user,
                'errors' => $errors,
                'old' => [
                    'name' => $name,
                    'phone' => $phone,
                    'email' => $email,
                    'comment' => $comment,
                ],
            ]);

            return;
        }

        $applicationId = Application::create(
            $courseId,
            $name,
            $phone,
            $email,
            $comment !== '' ? $comment : null,
            $user['id'] ?? null
        );

        Auth::start();
        $_SESSION['application_success'] = [
            'id' => $applicationId,
            'course_id' => (int) $course['id'],
            'course_name' => $course['name'],
        ];

        $this->redirect('/applications/success');
    }

    public function success(): void {
        Auth::start();

        $result = $_SESSION['application_success'] ?? null;
        unset($_SESSION['application_success']);

        if ($result === null) {
            $this->redirect('/courses');
        }

        $this->view('applications/success', [
            'title' => 'Заявка отправлена — Fluent',
            'result' => $result,
            'user' => Auth::user(),
        ]);
    }

    private function normalizePhone(string $phone): ?string {
        if (mb_strlen($phone) > 30 || !preg_match('/^[0-9+()\-\s]+$/', $phone)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);

        if (strlen($digits) === 11 && $digits[0] === '8') {
            $digits = '7' . substr($digits, 1);
        }

        if (!preg_match('/^7[3489]\d{9}$/', $digits)) {
            return null;
        }

        return sprintf(
            '+7 (%s) %s-%s-%s',
            substr($digits, 1, 3),
            substr($digits, 4, 3),
            substr($digits, 7, 2),
            substr($digits, 9, 2)
        );
    }
}
