<?php

namespace App\Admin\Controller;
use \App\Model\BookDetailsDTO;
use \App\Utilities\StaticHelpers;
class AdminController extends BaseAdminController
{
    public function __construct(
                               private \App\Repository\UsersRepository $userRepository,
                               \App\Repository\BookRepository $bookRepository,
                               \App\Utilities\AuthService $authService)
    {
        parent::__construct($bookRepository, $authService);
    }

    private function validateUploadedImage() : string
    {
        if(empty($_FILES) && empty($_FILES['cover']))
        {
            return "";
        }
        $file = $_FILES['cover'];

        if(!is_readable($file['tmp_name'])) return "";

        $imageName = "";

        if($file['error'] === 0 && $file['size'] !== 0)
        {
            $fileName = pathinfo($file['name'], PATHINFO_FILENAME);
            $name = preg_replace('/[^a-zA-Z0-9]/', "", $fileName);

            $originalImage = $file['tmp_name'];
            $imageName = $name . "-" . time() . ".jpg";

            $destImage = __DIR__ . "/../../../uploads/{$imageName}";
            $imageSize = getimagesize($originalImage);
            if(!empty($imageSize))
            {
                [$width, $height] = $imageSize;
                $maxDimensions = 400;
                $scaleFactor = $maxDimensions / max($width, $height);
                $newWidth = $width * $scaleFactor;
                $newHeight = $height * $scaleFactor;

                $img = imagecreatefromstring(file_get_contents($originalImage));
                if(!empty($img))
                {
                    $newImg = imagecreatetruecolor($newWidth, $newHeight);
                    imagecopyresampled($newImg, $img, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                    imagejpeg($newImg, $destImage);
                }
            }
        }

        return $imageName;
    }

    //================================ Navigation ================================
    public function displayAllAuthors() : void
    {
        $page = @($_GET['page']) ?? 1;
        $author = @(string)($_GET['author']) ?? "";
        if(!empty($author))
        {
            $additionalParams = array(
                'editFilter' => @$_GET['editFilter'] ?? 0
            );

            $this->displayBooksByAuthor($author, $page, RESULTS_DISPLAYED_ON_PAGE, $additionalParams);
            return;
        }

        parent::displayAllAuthors();
    }

    public function displayBooksByAuthor(string $author, int $page, int $limit, array $additionalParams = array()) : void
    {
        $entriesCount = $this->bookRepository->getAllBooksCountByAuthor($author);
        $totalPages = ceil($entriesCount / RESULTS_DISPLAYED_ON_PAGE);

        $paginationArray = StaticHelpers::createPaginationParams($page, $totalPages, [
            'previousHref'=> "/admin/authors?" . http_build_query(['author' => $author ,'page' => max(1, $page - 1)]),
            'nextHref' => "/admin/authors?" . http_build_query(['author' => $author,'page' => min($page + 1, $totalPages)])
        ]);
        $results = $this->bookRepository->fetchBooksByAuthor($author, $page, $limit);

        $this->render("../templates/authorsTable",array_merge(
            $additionalParams,
            $paginationArray,
            array(
                'rawFilters' => array(
                    'author' => $author
                ),
                'slug' => "authors",
                'subject' => array(
                    'type' => 'author',
                    'value' => $author
                ),
                'results' => $results
            )
        ));
    }

    public function displayAllGenres() : void
    {
        $page = @($_GET['page']) ?? 1;
        $genre = @(string)($_GET['genre']) ?? "";

        if(!empty($genre))
        {
            $additionalParams = array(
                'editFilter' => @$_GET['editFilter'] ?? 0
            );

            $this->displayBooksByGenre($genre, $page, RESULTS_DISPLAYED_ON_PAGE, $additionalParams);
            return;
        }

        parent::displayAllGenres();
    }

    public function displayBooksByGenre(string $genre, int $page, int $limit, array $additionalParams = array()) : void
    {
        $entriesCount = $this->bookRepository->getAllBooksCountByGenre($genre);
        $totalPages = ceil($entriesCount / RESULTS_DISPLAYED_ON_PAGE);

        $paginationArray = StaticHelpers::createPaginationParams($page, $totalPages, [
            'previousHref'=> "/admin/genres?" . http_build_query(['genre' => $genre ,'page' => max(1, $page - 1)]),
            'nextHref' => "/admin/genres?" . http_build_query(['genre' => $genre,'page' => min($page + 1, $totalPages)])
        ]);
        $results = $this->bookRepository->fetchBooksByGenre($genre, $page, $limit);

        $this->render("../templates/genresTable",array_merge(
            $additionalParams,
            $paginationArray,
            array(
                'rawFilters' => array(
                    'genres' => $genre
                ),
                'slug' => "genres",
                'subject' => array(
                    'type' => 'genre',
                    'value' => $genre
                ),
                'results' => $results
            )
        ));
    }

    public function displayAllLanguages() : void
    {
        $page = @($_GET['page']) ?? 1;
        $language = @(string)($_GET['language']) ?? "";

        if(!empty($language))
        {
            $additionalParams = array(
                'editFilter' => @$_GET['editFilter'] ?? 0
            );

            $this->displayBooksByLanguage($language, $page, RESULTS_DISPLAYED_ON_PAGE, $additionalParams);
        }

        parent::displayAllLanguages();
    }

    public function displayBooksByLanguage(string $language, int $page, int $limit, array $additionalParams = array()) : void
    {
        $entriesCount = $this->bookRepository->getAllBooksCountByLanguage($language);
        $totalPages = ceil($entriesCount / RESULTS_DISPLAYED_ON_PAGE);

        $paginationArray = StaticHelpers::createPaginationParams($page, $totalPages, [
            'previousHref'=> "/admin/languages?" . http_build_query(['language' => $language ,'page' => max(1, $page - 1)]),
            'nextHref' => "/admin/languages?" . http_build_query(['language' => $language,'page' => min($page + 1, $totalPages)])
        ]);
        $results = $this->bookRepository->fetchBooksByLanguage($language, $page, $limit);

        $this->render("../templates/languagesTable",array_merge(
            $additionalParams,
            $paginationArray,
            array(
                'rawFilters' => array(
                    'languages' => $language
                ),
                'slug' => "languages",
                'subject' => array(
                    'type' => 'language',
                    'value' => $language
                ),
                'results' => $results
            )
        ));
    }

    public function displayAllPublishers() : void
    {
        $page = @($_GET['page']) ?? 1;
        $publisher = @(string)($_GET['publisher']) ?? "";

        if(!empty($publisher))
        {
            $additionalParams = array(
                'editFilter' => @$_GET['editFilter'] ?? 0
            );

            $this->displayBooksByPublisher($publisher, $page, RESULTS_DISPLAYED_ON_PAGE, $additionalParams);
            return;
        }

        parent::displayAllPublishers();
    }

    public function displayBooksByPublisher(string $publisher, int $page, int $limit, array $additionalParams = array()) : void
    {
        $entriesCount = $this->bookRepository->getAllBooksCountByPublisher($publisher);
        $totalPages = ceil($entriesCount / RESULTS_DISPLAYED_ON_PAGE);

        $paginationArray = StaticHelpers::createPaginationParams($page, $totalPages, [
            'previousHref'=> "/admin/publishers?" . http_build_query(['publisher' => $publisher ,'page' => max(1, $page - 1)]),
            'nextHref' => "/admin/publishers?" . http_build_query(['publisher' => $publisher,'page' => min($page + 1, $totalPages)])
        ]);
        $results = $this->bookRepository->fetchBooksByPublisher($publisher, $page, $limit);

        $this->render("../templates/publishersTable",array_merge(
            $additionalParams,
            $paginationArray,
            array(
                'rawFilters' => array(
                    'publisher' => $publisher
                ),
                'slug' => "publishers",
                'subject' => array(
                    'type' => 'publisher',
                    'value' => $publisher
                ),
                'results' => $results
            )
        ));
    }

    //================================ Admin Functionality ================================

    public function displayAdminDashboard(array $rawFilters = array()) : void
    {
        $page = @($_GET['page']) ?? 1;
        $entriesCount = $this->bookRepository->getAllBooksCount();
        $totalPages = ceil($entriesCount / RESULTS_DISPLAYED_ON_PAGE);

        $results = $this->bookRepository->fetchAllByPage($page, RESULTS_DISPLAYED_ON_PAGE);

        $paginationArray = StaticHelpers::createPaginationParams($page, $totalPages, [
            'previousHref'=> "/admin?" . http_build_query(['page' => max(1, $page - 1)]),
            'nextHref' => "/admin?" . http_build_query(['page' => min($page + 1, $totalPages)])
        ]);

        $this->render("pages/index", array_merge(
                $paginationArray,
                array(
                    'rawFilters' => $rawFilters,
                    'results' => $results,
                )
            ));
    }

    public function displayFilteredResults() : void
    {
        if(!empty($_POST))
        {
            $rawFilters = $_POST;

            $filters = $this->processFilters($rawFilters);

            $page = @($_GET['page']) ?? 1;
            $entriesCount = $this->bookRepository->getAllBooksCount();
            $totalPages = ceil($entriesCount / RESULTS_DISPLAYED_ON_PAGE);

            $results = $this->bookRepository->fetchAllBooksByFilter($filters, $page, RESULTS_DISPLAYED_ON_PAGE);

            $paginationArray = StaticHelpers::createPaginationParams($page, $totalPages, [
                'previousHref' => "/admin?" . http_build_query(['page' => max(1, $page - 1)]),
                'nextHref' => "/admin?" . http_build_query(['page' => min($page + 1, $totalPages)])
            ]);

            $this->render("pages/index", array_merge(
                $paginationArray,
                array(
                    'rawFilters' => $rawFilters,
                    'results' => $results,
                )
            ));
        }

        $this->displayAdminDashboard();
    }

    public function deleteBookEntryById() : void
    {
        $id = @(int)($_POST['id']);
        if(!empty($id))
        {
            $this->bookRepository->switchAvailabilityState($id);
        }

        $lastPage = @$_POST['page'] ?? "";
        $author = @$_POST['author'] ?? "";
        if(!empty($lastPage) && !empty($author))
        {
            header("location: /admin/authors?" . http_build_query(["author" => $author]));
            return;
        }

        header("Location: /admin");
    }

    public function createBookEntry() : void
    {
        if(!empty($_POST))
        {
            $entryArray = array();
            $imageName = $this->validateUploadedImage();

            foreach ($_POST as $key => $var)
            {
                $entryArray[$key] = @(string)$var;
            }
            $entryArray['cover_name'] = $imageName;

            $this->bookRepository->createEntry($entryArray);
            header("Location: /admin");
        }

        $authors = $this->bookRepository->fetchAllAuthors();
        $genres = $this->bookRepository->fetchAllGenres();
        $languages = $this->bookRepository->fetchAllLanguages();

        $this->displayPage('createBook', [
            'authors' => $authors,
            'genres' => $genres,
            'languages' => $languages
        ]);
    }

    public function editValidator() : void
    {
        if(!empty(@$_GET['book_id']) && !empty(@$_GET['nav']))
        {
            $this->editBookEntry();
        }

        if(!empty(@$_GET['editFilter']))
        {
            $this->editFilter();
        }
    }

    public function editFilter() : void
    {
        if(!empty($_POST))
        {
            $result = null;

            match($_POST['subjectType'])
            {
                "author" => $this->editFilterAuthor($_POST['oldSubjectValue'], $_POST['newSubjectValue']),
                "publisher" => $this->editFilterPublisher($_POST['oldSubjectValue'], $_POST['newSubjectValue']),
                "genre" => $this->editFilterGenre($_POST['oldSubjectValue'], $_POST['newSubjectValue']),
                "language" => $this->editFilterLanguage($_POST['oldSubjectValue'], $_POST['newSubjectValue']),
            };

            header("Location: /admin/" . $_POST['slug'] . "?" . http_build_query([$_POST['subjectType'] => $_POST['newSubjectValue']]));
        }
    }

    public function editFilterAuthor(string $oldName, string $newName) : void
    {
        $this->bookRepository->updateAuthor($oldName, $newName);
    }

    public function editFilterPublisher(string $oldName, string $newName) : void
    {
        $this->bookRepository->updatePublisher($oldName, $newName);
    }

    public function editFilterGenre(string $oldName, string $newName) : void
    {
        $this->bookRepository->updateGenre($oldName, $newName);
    }

    public function editFilterLanguage(string $oldName, string $newName) : void
    {
        $this->bookRepository->updateLanguage($oldName, $newName);
    }


    public function editBookEntry() : void
    {
        $id = @($_GET['book_id'] ?? -1);
        $nav = @($_GET['nav']) ?? "";
        if(!empty($_POST))
        {
            $imageName = $this->validateUploadedImage();
            $values = array();
            foreach ($_POST as $name => $var)
            {
                $values[$name] = @(string)($var);
            }
            if(empty($_POST['available']))
            {
                $values['available'] = false;
            }
            $values['cover'] = $imageName;

            $details = new BookDetailsDTO();
            $details->arrayToObject($values);
            $details->book_id = $id;
            $this->bookRepository->updateById($id, $details);

            empty($nav) ? header("Location: /admin") : header("Location: /admin/". $nav);
        }

        $result = $this->bookRepository->fetchBookById($id);

        // These are used to populate the select fields
        $authors = $this->bookRepository->fetchAllAuthors();
        $genres = $this->bookRepository->fetchAllGenres();
        $languages = $this->bookRepository->fetchAllLanguages();
        $publishers = $this->bookRepository->fetchAllPublishers();

        if(empty($result))
        {
            echo "No books found with id: {$id}";
            return;
        }

        $this->displayPage("editBook", [
            'nav' => $nav,
            'result' => $result,
            'authors' => $authors,
            'genres' => $genres,
            'languages' => $languages,
            'publishers' => $publishers
        ]);
    }

    public function displayAllUsers() : void
    {
        $page = @($_GET['page']) ?? 1;
        $entriesCount = $this->userRepository->getCountUsers();
        $totalPages = ceil($entriesCount / RESULTS_DISPLAYED_ON_PAGE);

        $results = $this->userRepository->fetchAllUsers();

        $paginationArray = StaticHelpers::createPaginationParams($page, $totalPages, [
            'previousHref'=> "/admin/users?" . http_build_query(['page' => max(1, $page - 1)]),
            'nextHref' => "/admin/users?" . http_build_query(['page' => min($page + 1, $totalPages)])
        ]);

        $this->displayNavigation("users", array_merge(
            $paginationArray,
            array(
                'results' => $results
            )
        ));
    }
    public function deleteUser() : void
    {
        if(!empty($_POST))
        {
            $id = @(int)($_POST['id']);
            if(!empty($id))
            {
                $this->userRepository->deleteUserById($id);

                header("Location: /admin/users");
                die();
            }
        }

        $results = $this->userRepository->fetchAllUsers();

        $this->displayNavigation("users", [
            'results' => $results
        ]);
    }
    public function editUser() : void
    {
        if(!empty($_POST))
        {
            $details = new \App\Model\UserDetailsDTO();
            $details->arrayToObject($_POST);

            $this->userRepository->updateUser($details);

            header("Location: /admin/users");
        }

        $id = @(int)($_GET['id']);
        if(empty($id))
        {
            header("Location: /admin/users");
            die();
        }

        $user = $this->userRepository->fetchUserById($id);
        $roles = $this->userRepository->fetchRoles();

        parent::render("pages/editUser", [
            'rawFilters' => array(),
            'user' => $user,
            'roles' => $roles
        ]);
    }
}
