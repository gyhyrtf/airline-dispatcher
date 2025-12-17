<?php

class Crew
{
    /** @var CrewMember[] */
    private array $members = [];

    public function addMember(CrewMember $member): void
    {
        $this->members[] = $member;
    }

    /** @return CrewMember[] */
    public function listMembers(): array
    {
        return $this->members;
    }

    public function replaceMember(int $index, CrewMember $member): void
    {
        $this->members[$index] = $member;
    }
}
