<?php
$navigation_projects = require APPPATH . 'config/investor_projects.php';
?>
<li class="nav-item project-navigation">
    <a href="<?php echo site_url('projects'); ?>" class="nav-link">Our Projects <i class="fa-solid fa-chevron-down fa-2xs" aria-hidden="true"></i></a>
    <ul class="submenu">
        <li><a href="<?php echo site_url('projects'); ?>">All Projects</a></li>
        <?php foreach (array('Arshinagar', 'Rajshahi', 'Khulna') as $location):
            $location_projects = array_filter($navigation_projects, function ($project) use ($location) {
                return $project['city'] === $location;
            });
            $menu_id = 'project-location-' . strtolower($location);
        ?>
        <li class="project-location">
            <button type="button" class="project-location-toggle" aria-expanded="false" aria-controls="<?php echo $menu_id; ?>">
                <span><?php echo htmlspecialchars($location, ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="project-count" aria-label="<?php echo count($location_projects); ?> projects"><?php echo count($location_projects); ?></span>
                <i class="fa-solid fa-chevron-right fa-2xs" aria-hidden="true"></i>
            </button>
            <ul class="project-branches" id="<?php echo $menu_id; ?>">
                <?php foreach ($location_projects as $project):
                    $slug = basename(parse_url($project['url'], PHP_URL_PATH));
                ?>
                <li><a href="<?php echo site_url('projects/' . $slug); ?>"><?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </li>
        <?php endforeach; ?>
    </ul>
</li>
