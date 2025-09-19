<?php

class UserController
{
    private $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function index()
    {
        $users = $this->model->getAll();
        require_once VIEWS . "users/index.php";
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);

            // Validation
            $this->validateUser($name, $email, "?user/create");

            // لو كله تمام
            $this->model->create($name, $email);
            $_SESSION['success'] = "User added successfully!";
            header("Location: ?user/index");
            exit;
        } else {
            require_once VIEWS . "users/create.php";
        }
    }


    public function edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);

            // Validation
            $this->validateUser($name, $email, "?user/edit/$id");

            $this->model->update($id, $name, $email);
            $_SESSION['success'] = "User updated successfully!";
            header("Location: ?user/index");
            exit;
        } else {
            $user = $this->model->getById($id);
            require_once VIEWS . "users/edit.php";
        }
    }


    public function delete($id)
    {
        $this->model->delete($id);
        $_SESSION['success'] = "User deleted successfully!";
        header("Location: ?user/index");
        exit;
    }
    private function validateUser($name, $email, $redirectUrl)
    {
        if (empty($name) || strlen($name) < 3) {
            $_SESSION['error'] = "Name must be at least 3 characters.";
            header("Location: $redirectUrl");
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "Invalid email address.";
            header("Location: $redirectUrl");
            exit;
        }
    }
}
