{extends file='layout.tpl'}

{block name=content}
    <p class="back"><a href="/">← Back to home</a></p>

    <article class="post-full">
        <img class="post-full-image" src="{$post->image}" alt="{$post->title}">
        <h1>{$post->title}</h1>
        <p class="post-lead">{$post->description}</p>

        <div class="post-full-meta">
            <time datetime="{$post->createdAt|date_format:'%Y-%m-%d'}">
                {$post->createdAt|date_format:'%b %d, %Y'}
            </time>
            <span>{$post->views} views</span>
        </div>

        <div class="post-categories">
            {foreach $categories as $category}
                <a href="/category/{$category->id}">{$category->title}</a>
            {/foreach}
        </div>

        <div class="post-content">{$post->content}</div>
    </article>

    {if $similar}
        <section class="similar">
            <h2>Similar articles</h2>
            <div class="post-grid">
                {foreach $similar as $item}
                    <article class="post-card">
                        <a class="post-image-link" href="/post/{$item->id}">
                            <img class="post-image" src="{$item->image}" alt="{$item->title}">
                        </a>
                        <div class="post-body">
                            <h3><a href="/post/{$item->id}">{$item->title}</a></h3>
                            <p>{$item->description}</p>
                            <div class="post-meta">
                                <time datetime="{$item->createdAt|date_format:'%Y-%m-%d'}">
                                    {$item->createdAt|date_format:'%b %d, %Y'}
                                </time>
                                <span>{$item->views} views</span>
                            </div>
                        </div>
                    </article>
                {/foreach}
            </div>
        </section>
    {/if}
{/block}
