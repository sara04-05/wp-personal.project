<?php
/**
 * Template part for displaying health article posts
 *
 * @package Medical_Clinic_Theme
 */

$article_id = get_the_ID();
$author_name = get_post_meta($article_id, '_medical_clinic_article_author', true);
$read_time = get_post_meta($article_id, '_medical_clinic_article_read_time', true);
$views = get_post_meta($article_id, '_medical_clinic_article_views', true) ?: 0;
$categories = get_the_terms($article_id, 'health_category');

?>

<article id="article-<?php the_ID(); ?>" <?php post_class('health-article'); ?>>
    <header class="article-header">
        <?php if (has_post_thumbnail()): ?>
            <div class="article-thumbnail">
                <?php the_post_thumbnail('large', array('alt' => get_the_title())); ?>
            </div>
        <?php endif; ?>

        <div class="article-meta">
            <?php if ($categories): ?>
                <div class="article-categories">
                    <?php foreach ($categories as $category): ?>
                        <a href="<?php echo get_term_link($category); ?>" class="category-link">
                            <?php echo esc_html($category->name); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php the_title('<h1 class="article-title">', '</h1>'); ?>

            <div class="article-info">
                <div class="article-author">
                    <i class="icon-user" aria-hidden="true"></i>
                    <span><?php echo esc_html($author_name ?: get_the_author()); ?></span>
                </div>

                <div class="article-date">
                    <i class="icon-calendar" aria-hidden="true"></i>
                    <span><?php echo get_the_date(); ?></span>
                </div>

                <?php if ($read_time): ?>
                    <div class="article-read-time">
                        <i class="icon-clock" aria-hidden="true"></i>
                        <span><?php printf(__('%s min read', 'medical-clinic'), esc_html($read_time)); ?></span>
                    </div>
                <?php endif; ?>

                <div class="article-views">
                    <i class="icon-eye" aria-hidden="true"></i>
                    <span><?php printf(__('%s views', 'medical-clinic'), number_format($views)); ?></span>
                </div>
            </div>
        </div>
    </header>

    <div class="article-content">
        <?php the_content(); ?>

        <?php
        wp_link_pages(array(
            'before' => '<div class="page-links">' . esc_html__('Pages:', 'medical-clinic'),
            'after' => '</div>',
        ));
        ?>
    </div>

    <footer class="article-footer">
        <div class="article-tags">
            <?php
            $tags = get_the_tags();
            if ($tags):
            ?>
                <div class="tags-list">
                    <i class="icon-tag" aria-hidden="true"></i>
                    <?php foreach ($tags as $tag): ?>
                        <a href="<?php echo get_tag_link($tag); ?>" class="tag-link">
                            <?php echo esc_html($tag->name); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="article-share">
            <span class="share-label"><?php _e('Share this article:', 'medical-clinic'); ?></span>
            <div class="share-buttons">
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" target="_blank" class="share-btn facebook" aria-label="<?php esc_attr_e('Share on Facebook', 'medical-clinic'); ?>">
                    <i class="icon-facebook" aria-hidden="true"></i>
                </a>
                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" target="_blank" class="share-btn twitter" aria-label="<?php esc_attr_e('Share on Twitter', 'medical-clinic'); ?>">
                    <i class="icon-twitter" aria-hidden="true"></i>
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(get_permalink()); ?>" target="_blank" class="share-btn linkedin" aria-label="<?php esc_attr_e('Share on LinkedIn', 'medical-clinic'); ?>">
                    <i class="icon-linkedin" aria-hidden="true"></i>
                </a>
                <a href="mailto:?subject=<?php echo urlencode(get_the_title()); ?>&body=<?php echo urlencode(get_permalink()); ?>" class="share-btn email" aria-label="<?php esc_attr_e('Share via Email', 'medical-clinic'); ?>">
                    <i class="icon-email" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <?php
        // Related articles
        $related_args = array(
            'post_type' => 'health_article',
            'posts_per_page' => 3,
            'post__not_in' => array($article_id),
            'orderby' => 'rand'
        );

        if ($categories) {
            $category_ids = wp_list_pluck($categories, 'term_id');
            $related_args['tax_query'] = array(
                array(
                    'taxonomy' => 'health_category',
                    'field' => 'term_id',
                    'terms' => $category_ids,
                ),
            );
        }

        $related_articles = get_posts($related_args);

        if ($related_articles):
        ?>
            <div class="related-articles">
                <h3><?php _e('Related Articles', 'medical-clinic'); ?></h3>
                <div class="related-articles-grid">
                    <?php foreach ($related_articles as $related): ?>
                        <div class="related-article-item">
                            <?php if (has_post_thumbnail($related->ID)): ?>
                                <div class="related-article-thumb">
                                    <a href="<?php echo get_permalink($related->ID); ?>">
                                        <?php echo get_the_post_thumbnail($related->ID, 'medium', array('alt' => $related->post_title)); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            <div class="related-article-info">
                                <h4><a href="<?php echo get_permalink($related->ID); ?>"><?php echo esc_html($related->post_title); ?></a></h4>
                                <div class="related-article-meta">
                                    <span class="date"><?php echo get_the_date('', $related->ID); ?></span>
                                    <?php
                                    $related_read_time = get_post_meta($related->ID, '_medical_clinic_article_read_time', true);
                                    if ($related_read_time):
                                    ?>
                                        <span class="read-time"><?php printf(__('%s min read', 'medical-clinic'), esc_html($related_read_time)); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="article-author-bio">
            <div class="author-avatar">
                <?php echo get_avatar(get_the_author_meta('ID'), 80); ?>
            </div>
            <div class="author-info">
                <h4><?php _e('About the Author', 'medical-clinic'); ?></h4>
                <p><?php echo esc_html(get_the_author_meta('description')); ?></p>
                <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>" class="author-link">
                    <?php _e('View all articles by', 'medical-clinic'); ?> <?php the_author(); ?>
                </a>
            </div>
        </div>
    </footer>
</article><!-- #article-<?php the_ID(); ?> -->