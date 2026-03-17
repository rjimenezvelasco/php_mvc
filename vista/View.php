<?php
class View {
    /**
     * Render the application view.
     *
     * For this example we simply include the HTML template located in
     * the project root (indice.php). Any dynamic data passed to this
     * method can be accessed by the template via the $data variable.
     *
     * @param mixed $data Data to display in the view
     */
    public function render($data = null) {
        // make $data available inside the included file
        if (!is_null($data)) {
            // the template can use <?= htmlspecialchars(
            //    $data, ENT_QUOTES, 'UTF-8') 
        }

        $template = __DIR__ . '/../indice.php';
        if (file_exists($template)) {
            include $template;
        } else {
            // fallback if the HTML file cannot be found
            echo "<h3>" . htmlspecialchars($data, ENT_QUOTES, 'UTF-8') . "</h3>";
        }
    }
}
?>
