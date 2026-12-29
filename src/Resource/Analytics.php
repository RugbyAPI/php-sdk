<?php

declare(strict_types=1);

namespace RugbyApi\Resource;

use RugbyApi\Client;
use RugbyApi\Response;

/** Fourteen analyses of a team, a competition or a season. Give at least one of the three. A team can be combined with either of the others. The figures come as the answer's data, with `scope`, `basis` and `notes` in its meta. */
final class Analytics
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * When points are scored and conceded, in ten-minute bands. Needs the Live plan.
     *
     * GET /v1/analytics/scoring-bands
     *
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function scoringBands(?string $team = null, ?string $competition = null, ?string $season = null): Response
    {
        return $this->client->get('/v1/analytics/scoring-bands', [
            'team' => $team,
            'competition' => $competition,
            'season' => $season,
        ]);
    }

    /**
     * Half-time leads, comebacks, lead changes and close games. Needs the Live plan.
     *
     * GET /v1/analytics/game-state
     *
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function gameState(?string $team = null, ?string $competition = null, ?string $season = null): Response
    {
        return $this->client->get('/v1/analytics/game-state', [
            'team' => $team,
            'competition' => $competition,
            'season' => $season,
        ]);
    }

    /**
     * How often sides earn the try bonus and the losing bonus. Needs the Live plan.
     *
     * GET /v1/analytics/bonus-points
     *
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function bonusPoints(?string $team = null, ?string $competition = null, ?string $season = null): Response
    {
        return $this->client->get('/v1/analytics/bonus-points', [
            'team' => $team,
            'competition' => $competition,
            'season' => $season,
        ]);
    }

    /**
     * Cards, and the points they cost while a player is off. Needs the Live plan.
     *
     * GET /v1/analytics/discipline
     *
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function discipline(?string $team = null, ?string $competition = null, ?string $season = null): Response
    {
        return $this->client->get('/v1/analytics/discipline', [
            'team' => $team,
            'competition' => $competition,
            'season' => $season,
        ]);
    }

    /**
     * Conversions landed out of tries scored, by team and by kicker. Needs the Live plan.
     *
     * GET /v1/analytics/goal-kicking
     *
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function goalKicking(?string $team = null, ?string $competition = null, ?string $season = null): Response
    {
        return $this->client->get('/v1/analytics/goal-kicking', [
            'team' => $team,
            'competition' => $competition,
            'season' => $season,
        ]);
    }

    /**
     * What replacements add in points, tries and cards. Needs the Live plan.
     *
     * GET /v1/analytics/bench
     *
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function bench(?string $team = null, ?string $competition = null, ?string $season = null): Response
    {
        return $this->client->get('/v1/analytics/bench', [
            'team' => $team,
            'competition' => $competition,
            'season' => $season,
        ]);
    }

    /**
     * Players used, changes to the starting side and usual pairings. Needs the Live plan.
     *
     * GET /v1/analytics/rotation
     *
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function rotation(?string $team = null, ?string $competition = null, ?string $season = null): Response
    {
        return $this->client->get('/v1/analytics/rotation', [
            'team' => $team,
            'competition' => $competition,
            'season' => $season,
        ]);
    }

    /**
     * Home and away win rates and margins. Needs the Live plan.
     *
     * GET /v1/analytics/home-advantage
     *
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function homeAdvantage(?string $team = null, ?string $competition = null, ?string $season = null): Response
    {
        return $this->client->get('/v1/analytics/home-advantage', [
            'team' => $team,
            'competition' => $competition,
            'season' => $season,
        ]);
    }

    /**
     * Total points and winning margins: averages and how they spread. Needs the Live plan.
     *
     * GET /v1/analytics/totals
     *
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function totals(?string $team = null, ?string $competition = null, ?string $season = null): Response
    {
        return $this->client->get('/v1/analytics/totals', [
            'team' => $team,
            'competition' => $competition,
            'season' => $season,
        ]);
    }

    /**
     * Each referee beside the average, for points, cards and close games. Needs the Live plan.
     *
     * GET /v1/analytics/referees
     *
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function referees(?string $team = null, ?string $competition = null, ?string $season = null): Response
    {
        return $this->client->get('/v1/analytics/referees', [
            'team' => $team,
            'competition' => $competition,
            'season' => $season,
        ]);
    }

    /**
     * Results by rain, wind and temperature at kickoff. Needs the Live plan.
     *
     * GET /v1/analytics/weather
     *
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function weather(?string $team = null, ?string $competition = null, ?string $season = null): Response
    {
        return $this->client->get('/v1/analytics/weather', [
            'team' => $team,
            'competition' => $competition,
            'season' => $season,
        ]);
    }

    /**
     * Days of rest and distance from home, beside results. Needs the Live plan.
     *
     * GET /v1/analytics/rest-travel
     *
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function restTravel(?string $team = null, ?string $competition = null, ?string $season = null): Response
    {
        return $this->client->get('/v1/analytics/rest-travel', [
            'team' => $team,
            'competition' => $competition,
            'season' => $season,
        ]);
    }

    /**
     * Who scores the first try and when, and how often that side wins. Needs the Live plan.
     *
     * GET /v1/analytics/first-try
     *
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function firstTry(?string $team = null, ?string $competition = null, ?string $season = null): Response
    {
        return $this->client->get('/v1/analytics/first-try', [
            'team' => $team,
            'competition' => $competition,
            'season' => $season,
        ]);
    }

    /**
     * Attendance by team, ground and season. Needs the Live plan.
     *
     * GET /v1/analytics/crowds
     *
     * @param string|null $team a team id, such as tm_2SF953S
     * @param string|null $competition a competition id, such as cp_2HH5V21
     * @param string|null $season a season id, such as ss_2430VBG
     */
    public function crowds(?string $team = null, ?string $competition = null, ?string $season = null): Response
    {
        return $this->client->get('/v1/analytics/crowds', [
            'team' => $team,
            'competition' => $competition,
            'season' => $season,
        ]);
    }
}
