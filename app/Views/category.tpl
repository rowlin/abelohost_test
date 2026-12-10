{extends file='layout.tpl'}

{block name=content}
    <p class="back"><a href="/">← Back to home</a></p>

    <h1>{$category->title}</h1>
    <p class="category-description">{$category->description}</p>

    <div class="post-grid">
        {foreach $posts as $post}
            <article class="post-card">
                <img class="post-image" src="{$post->image}" alt="{$post->title}">
                <div class="post-body">
                    <h3>{$post->title}</h3>
                    <p>{$post->description}</p>
                    <div class="post-meta">
                        <time datetime="{$post->createdAt|date_format:'%Y-%m-%d'}">
                            {$post->createdAt|date_format:'%b %d, %Y'}
                        </time>
                        <span>{$post->views} views</span>
                    </div>
                </div>
            </article>
        {foreachelse}
            <p class="empty">No posts in this category yet.</p>
        {/foreach}
    </div>
{/block}
