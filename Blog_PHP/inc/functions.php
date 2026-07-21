<?php
require_once 'database.php';

function getCurrentURL() {
    return (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

function isActivePage($current_page, $page_name) {
    return ($current_page == $page_name) ? 'active' : '';
}

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function updateVisitCounter($page) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $db = Database::getInstance();
    $db->addVisit($page, $ip);
    return $db->getTotalVisits();
}

function getVisitCounter() {
    $db = Database::getInstance();
    return $db->getTotalVisits();
}

function logActivity($type, $data) {
    $db = Database::getInstance();
    $ip = $_SERVER['REMOTE_ADDR'];
    return $db->addActivity($ip, $type, $data);
}

function processComment() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_comment'])) {
        $page = sanitize($_POST['page_name']);
        $author = sanitize($_POST['author_name']);
        $email = sanitize($_POST['author_email'] ?? '');
        $comment = sanitize($_POST['comment']);
        
        if (!empty($author) && !empty($comment)) {
            $db = Database::getInstance();
            $db->addComment($page, $author, $email, $comment);
            logActivity('comment', ['page' => $page, 'author' => $author]);
            return true;
        }
    }
    return false;
}

function displayComments($page) {
    $db = Database::getInstance();
    $comments = $db->getComments($page);
    
    if (empty($comments)) {
        return '<p><em>Aún no hay comentarios. ¡Sé el primero en compartir tu opinión!</em></p>';
    }
    
    $html = '<div class="comments-list">';
    foreach ($comments as $comment) {
        $html .= '
        <div class="comment-item">
            <strong>' . htmlspecialchars($comment['author_name']) . '</strong>
            <small>' . date('d/m/Y H:i', strtotime($comment['created_at'])) . '</small>
            <p>' . nl2br(htmlspecialchars($comment['comment'])) . '</p>
        </div>';
    }
    $html .= '</div>';
    return $html;
}

function displayCommentForm($page) {
    return '
    <div class="comment-form">
        <h3>Deja tu comentario</h3>
        <form method="POST" action="">
            <input type="hidden" name="page_name" value="' . $page . '">
            <input type="text" name="author_name" placeholder="Tu nombre *" required>
            <input type="email" name="author_email" placeholder="Tu email (opcional)">
            <textarea name="comment" placeholder="Tu comentario *" rows="4" required></textarea>
            <button type="submit" name="submit_comment" class="btn">Publicar comentario</button>
        </form>
    </div>';
}
?>