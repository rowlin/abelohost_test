{extends file='layout.tpl'}

{block name=content}
    <p class="back"><a href="/">← Back to home</a></p>

    <h1>{$category->title}</h1>
    <p class="category-description">{$category->description}</p>

    <div class="category-toolbar">
        <div class="sort-control">
            <span>Sort:</span>
            <a class="sort-link {if $sort == 'date'}active{/if}" href="/category/{$category->id}?sort=date">By date</a>
            <a class="sort-link {if $sort == 'views'}active{/if}" href="/category/{$category->id}?sort=views">By views</a>
        </div>
        <span class="post-total">{$total} articles</span>
    </div>

    <div class="post-grid">
        {foreach $posts as $post}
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
        {foreachelse}
            <p class="empty">No posts in this category yet.</p>
        {/foreach}
    </div>

    {if $pages > 1}
        <nav class="pagination">
            {if $page > 1}
                <a class="page" href="/category/{$category->id}?sort={$sort}&page={$page-1}">← Prev</a>
            {/if}

            {for $p=1 to $pages}
                {if $p == $page}
                    <span class="page active">{$p}</span>
                {else}
                    <a class="page" href="/category/{$category->id}?sort={$sort}&page={$p}">{$p}</a>
                {/if}
            {/for}

            {if $page < $pages}
                <a class="page" href="/category/{$category->id}?sort={$sort}&page={$page+1}">Next →</a>
            {/if}
        </nav>
    {/if}
{/block}
