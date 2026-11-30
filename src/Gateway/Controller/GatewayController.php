<?php

namespace App\Gateway\Controller;

class GatewayController extends BaseGatewayController
{
    public function __construct(
        \App\Utilities\AuthService $authService
    ){
        parent::__construct($authService);
        $this->showFilters = false;
    }

    public function login() : void
    {
        $errors = array();

        if($this->authService->isLoggedIn())
        {
            header("Location: /");
            return;
        }

        if (!empty($_POST))
        {
            $email = @(string)($_POST['email']) ?? "";
            $password = @(string)($_POST['password']) ?? "";
            $role = "";

            if($this->authService->handleLogin($email, $password, $role))
            {
                match($role)
                {
                    'admin' => header("Location: /admin"),
                    'editor'=> header("Location: /admin"),
                    default => header("Location: /") // covering both user and whatever shady role shows up
                };

                return;
            }
            $errors[] = "A field was incorrect, try again";
        }

        $this->render("login", [
            'errors' => $errors
        ]);
    }

    public function Logout()
    {
        $this->authService->handleLogout();
         header("Location: /");
         die();
    }

    public function register() : void
    {
        $errors = array();
        if($this->authService->isLoggedIn())
        {
            header("Location: /");
            return;
        }

        if(!empty($_POST))
        {
            if(empty($_POST['TOS']))
            {
                $errors[] = "You have to agree with the TOS to register!";
            }
            else
            {
                $email = @(string)($_POST['email']) ?? "";
                $password = @(string)($_POST['password']) ?? "";
                $name = @(string)($_POST['name']) ?? "";

                if($this->authService->handleRegister($email, $password, $name, $errors))
                {
                    header("Location: /login");
                    return;
                }
            }
        }

        $this->render("register", [
            'errors' => $errors
        ]);
    }

    public function changePassword() : void
    {
        $errors = array();
        if(!$this->authService->isLoggedIn())
        {
            header("/");
            return;
        }
        if(!empty($_POST))
        {
            if(!empty($_POST['oldPassword']) && !empty($_POST['newPassword']) && !empty($_POST['repeatPassword']))
            {
                if($this->authService->checkPassword($_SESSION['userId'], $_POST['oldPassword'], $errors))
                {
                    if($_POST['newPassword'] === $_POST['repeatPassword'])
                    {
                        $this->authService->updatePassword($_SESSION['userId'], $_POST['newPassword']);
                    }
                    else
                    {
                        $errors = ["Passwords didn't match!"];
                    }
                }
            }
            else
            {
                $errors = ['Please fill all the fields'];
            }

        }

        $this->render("changePassword", [
            'errors' => $errors
        ]);
    }
}