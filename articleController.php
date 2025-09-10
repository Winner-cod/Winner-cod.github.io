<?php  
require_once 'model/db.php';
require_once 'model/modelArticle.php';

class ArticleController {
    private $taskModel;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->taskModel = new Article($this->db);
    }

    public function showCreateForm() {
        include 'Vue/article/create.php';
    
        } 

    public function createArticle($data) {
        $this->checkLogin();
        session_start();
        $user_id = $_SESSION['users']['id'];
        $this->taskModel->addArticle($data['title'], $data['content'],  $data['created_at'], $data['updated_at'], $user_id);

        header('Location: /articles');
    }

    public function showEditForm($articleId) {
        $this->checkLogin();
        $task = $this->taskModel->getArticlesById($articleId);
        include 'Vue/article/edit.php';
    }

    public function updateArticle($articleId) {
        $this->checkLogin();
    
        $title = $_POST['title'];
        $content = $_POST['content'];
        $create_at = $_POST['created_at'];
        $updated_at = $_POST['updated_at'];
    
        $this->taskModel->updateArticleId($articleId, $title, $content,  $create_at, $updated_at);
    
        header('Location: /articles');
        exit;
    }

    public function deleteArticleById($article_id) { 
        $this->taskModel->deleteArticleId($article_id);
    
        header('Location: /articles');
        exit;
    }
    
    

    public function checkLogin(){
        session_start();
        if(!isset($_SESSION["users"])){
            header("Location: /login");
            exit();
        }
    }

    public function listeArticles(){
        $this->checkLogin();
        $user_id = $_SESSION['users']['id'];
        $articles = $this->taskModel->getArticleByUser($user_id);
        include 'Vue/article/articles.php';
    }

    

}




?>