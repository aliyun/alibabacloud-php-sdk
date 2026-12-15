<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DtsAI\V20260401\Models;

use AlibabaCloud\Dara\Model;

class WebFetchShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $agentName;

    /**
     * @var bool
     */
    public $includeScreenshot;

    /**
     * @var string
     */
    public $outputFormat;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $reservedShrink;

    /**
     * @var string
     */
    public $url;
    protected $_name = [
        'agentName' => 'AgentName',
        'includeScreenshot' => 'IncludeScreenshot',
        'outputFormat' => 'OutputFormat',
        'regionId' => 'RegionId',
        'reservedShrink' => 'Reserved',
        'url' => 'Url',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentName) {
            $res['AgentName'] = $this->agentName;
        }

        if (null !== $this->includeScreenshot) {
            $res['IncludeScreenshot'] = $this->includeScreenshot;
        }

        if (null !== $this->outputFormat) {
            $res['OutputFormat'] = $this->outputFormat;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->reservedShrink) {
            $res['Reserved'] = $this->reservedShrink;
        }

        if (null !== $this->url) {
            $res['Url'] = $this->url;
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
        if (isset($map['AgentName'])) {
            $model->agentName = $map['AgentName'];
        }

        if (isset($map['IncludeScreenshot'])) {
            $model->includeScreenshot = $map['IncludeScreenshot'];
        }

        if (isset($map['OutputFormat'])) {
            $model->outputFormat = $map['OutputFormat'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['Reserved'])) {
            $model->reservedShrink = $map['Reserved'];
        }

        if (isset($map['Url'])) {
            $model->url = $map['Url'];
        }

        return $model;
    }
}
