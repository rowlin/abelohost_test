{extends file='layout.tpl'}

{block name=content}
    <h1>Последние статьи</h1>

    {foreach $sections as $section}
        <section class="category">
            <h2>{$section.title}</h2>
            <p class="category-description">{$section.description}</p>

            <div class="post-grid">
                {foreach $section.posts as $post}
                    <article class="post-card">
                        <img class="post-image" src="{$post->image}" alt="{$post->title}">
                        <div class="post-body">
                            <h3>{$post->title}</h3>
                            <p>{$post->description}</p>
                            <div class="post-meta">
                                <time datetime="{$post->createdAt|date_format:'%Y-%m-%d'}">
                                    {$post->createdAt|date_format:'%d.%m.%Y'}
                                </time>
                                <span>{$post->views} просмотров</span>
                            </div>
                        </div>
                    </article>
                {/foreach}
            </div>
        </section>
    {foreachelse}
        <p class="empty">Статей пока нет.</p>
    {/foreach}
{/block}
