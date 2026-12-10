{extends file='layout.tpl'}

{block name=content}
    {foreach $sections as $section}
        <section class="category">
            <h2>{$section.title}</h2>
            <p class="category-description">{$section.description}</p>

            <div class="post-grid">
                {foreach $section.posts as $post}
                    <article class="post-card">
                        <a class="post-image-link" href="/post/{$post->id}">
                            <img class="post-image" src="{$post->image}" alt="{$post->title}">
                        </a>
                        <div class="post-body">
                            <h3><a href="/post/{$post->id}">{$post->title}</a></h3>
                            <p>{$post->description}</p>
                            <div class="post-meta">
                                <time datetime="{$post->createdAt|date_format:'%Y-%m-%d'}">
                                    {$post->createdAt|date_format:'%b %d, %Y'}
                                </time>
                                <span>{$post->views} views</span>
                            </div>
                        </div>
                    </article>
                {/foreach}
            </div>

            <div class="category-actions">
                <form class="category-action" method="get" action="/category/{$section.id}">
                    <button class="button" type="submit">All articles</button>
                </form>
            </div>
        </section>
    {foreachelse}
        <p class="empty">No posts yet.</p>
    {/foreach}
{/block}
