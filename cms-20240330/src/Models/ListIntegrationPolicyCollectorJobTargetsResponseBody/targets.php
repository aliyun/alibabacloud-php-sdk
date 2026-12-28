<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyCollectorJobTargetsResponseBody;

use AlibabaCloud\Dara\Model;

class targets extends Model
{
    /**
     * @var string[]
     */
    public $discoveredLabels;

    /**
     * @var string
     */
    public $globalUrl;

    /**
     * @var string
     */
    public $health;

    /**
     * @var string[]
     */
    public $labels;

    /**
     * @var string
     */
    public $lastError;

    /**
     * @var string
     */
    public $lastScrape;

    /**
     * @var float
     */
    public $lastScrapeDuration;

    /**
     * @var int
     */
    public $lastScrapeSeries;

    /**
     * @var string
     */
    public $scrapePool;

    /**
     * @var string
     */
    public $scrapeUrl;

    /**
     * @var string
     */
    public $state;
    protected $_name = [
        'discoveredLabels' => 'discoveredLabels',
        'globalUrl' => 'globalUrl',
        'health' => 'health',
        'labels' => 'labels',
        'lastError' => 'lastError',
        'lastScrape' => 'lastScrape',
        'lastScrapeDuration' => 'lastScrapeDuration',
        'lastScrapeSeries' => 'lastScrapeSeries',
        'scrapePool' => 'scrapePool',
        'scrapeUrl' => 'scrapeUrl',
        'state' => 'state',
    ];

    public function validate()
    {
        if (\is_array($this->discoveredLabels)) {
            Model::validateArray($this->discoveredLabels);
        }
        if (\is_array($this->labels)) {
            Model::validateArray($this->labels);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->discoveredLabels) {
            if (\is_array($this->discoveredLabels)) {
                $res['discoveredLabels'] = [];
                foreach ($this->discoveredLabels as $key1 => $value1) {
                    $res['discoveredLabels'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->globalUrl) {
            $res['globalUrl'] = $this->globalUrl;
        }

        if (null !== $this->health) {
            $res['health'] = $this->health;
        }

        if (null !== $this->labels) {
            if (\is_array($this->labels)) {
                $res['labels'] = [];
                foreach ($this->labels as $key1 => $value1) {
                    $res['labels'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->lastError) {
            $res['lastError'] = $this->lastError;
        }

        if (null !== $this->lastScrape) {
            $res['lastScrape'] = $this->lastScrape;
        }

        if (null !== $this->lastScrapeDuration) {
            $res['lastScrapeDuration'] = $this->lastScrapeDuration;
        }

        if (null !== $this->lastScrapeSeries) {
            $res['lastScrapeSeries'] = $this->lastScrapeSeries;
        }

        if (null !== $this->scrapePool) {
            $res['scrapePool'] = $this->scrapePool;
        }

        if (null !== $this->scrapeUrl) {
            $res['scrapeUrl'] = $this->scrapeUrl;
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['discoveredLabels'])) {
            if (!empty($map['discoveredLabels'])) {
                $model->discoveredLabels = [];
                foreach ($map['discoveredLabels'] as $key1 => $value1) {
                    $model->discoveredLabels[$key1] = $value1;
                }
            }
        }

        if (isset($map['globalUrl'])) {
            $model->globalUrl = $map['globalUrl'];
        }

        if (isset($map['health'])) {
            $model->health = $map['health'];
        }

        if (isset($map['labels'])) {
            if (!empty($map['labels'])) {
                $model->labels = [];
                foreach ($map['labels'] as $key1 => $value1) {
                    $model->labels[$key1] = $value1;
                }
            }
        }

        if (isset($map['lastError'])) {
            $model->lastError = $map['lastError'];
        }

        if (isset($map['lastScrape'])) {
            $model->lastScrape = $map['lastScrape'];
        }

        if (isset($map['lastScrapeDuration'])) {
            $model->lastScrapeDuration = $map['lastScrapeDuration'];
        }

        if (isset($map['lastScrapeSeries'])) {
            $model->lastScrapeSeries = $map['lastScrapeSeries'];
        }

        if (isset($map['scrapePool'])) {
            $model->scrapePool = $map['scrapePool'];
        }

        if (isset($map['scrapeUrl'])) {
            $model->scrapeUrl = $map['scrapeUrl'];
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        return $model;
    }
}
