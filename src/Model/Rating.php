<?php

declare(strict_types=1);

namespace App\Model;

use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Rating
{
    private ?int $id = null;

    private ?Video $video = null;

    private ?User $user = null;

    private ?int $rate = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVideo(): ?Video
    {
        return $this->video;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function getRate(): ?int
    {
        return $this->rate;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function setVideo(Video $video): self
    {
        $this->video = $video;
        return $this;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function setRate(int $rate): self
    {
        $this->rate = $rate;
        return $this;
    }
}
