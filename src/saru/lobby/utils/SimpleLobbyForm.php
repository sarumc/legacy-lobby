<?php

declare(strict_types=1);

namespace saru\lobby\utils;

final class SimpleLobbyForm extends LobbyForm
{
    private string $title = '';
    private string $content = '';
    /** @var array<string, array{text: string, image: string}> */
    private array $buttons = [];

    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function setContent(string $content): self
    {
        $this->content = $content;
        return $this;
    }

    public function addButton(string $text, string $imagePath = ''): self
    {
        $this->buttons[] = ['text' => $text, 'image' => $imagePath];
        return $this;
    }

    public function jsonSerialize(): array
    {
        $buttons = [];
        foreach ($this->buttons as $b) {
            $entry = ['text' => $b['text']];
            if ($b['image'] !== '') {
                $entry['image'] = ['type' => 'path', 'data' => $b['image']];
            }
            $buttons[] = $entry;
        }
        return [
            'type' => 'form',
            'title' => $this->title,
            'content' => $this->content,
            'buttons' => $buttons,
        ];
    }
}
