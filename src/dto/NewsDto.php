<?php
namespace App\dto;
class NewsDto {

    public function __construct(private string $pubDate, private string $shortDescription, private string $link,
                                private string $title, private string $description, private string $source)
    {
        $this->pubDate = $pubDate;
        $this->shortDescription = $shortDescription;
        $this->link = $link;
        $this->title = $title;
        $this->description = $description;
    }
    public function getPubDate(): string
    {
        return $this->pubDate;
    }
    public function getShortDescription(): string{
        return $this->shortDescription;
    }
    public function getLink(): string{
        return $this->link;
    }
    public function getTitle(): string{
        return $this->title;
    }
    public function getDescription(): string{
        return $this->description;
    }
    public function getSource(): string{
        return $this->source;
    }
    //закомитеть ток это
}
