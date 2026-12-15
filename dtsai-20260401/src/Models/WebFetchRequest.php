<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DtsAI\V20260401\Models;

use AlibabaCloud\Dara\Model;

class WebFetchRequest extends Model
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
     * @var mixed[]
     */
    public $reserved;

    /**
     * @var string
     */
    public $url;
    protected $_name = [
        'agentName' => 'AgentName',
        'includeScreenshot' => 'IncludeScreenshot',
        'outputFormat' => 'OutputFormat',
        'regionId' => 'RegionId',
        'reserved' => 'Reserved',
        'url' => 'Url',
    ];

    public function validate()
    {
        if (\is_array($this->reserved)) {
            Model::validateArray($this->reserved);
        }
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

        if (null !== $this->reserved) {
            if (\is_array($this->reserved)) {
                $res['Reserved'] = [];
                foreach ($this->reserved as $key1 => $value1) {
                    $res['Reserved'][$key1] = $value1;
                }
            }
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
            if (!empty($map['Reserved'])) {
                $model->reserved = [];
                foreach ($map['Reserved'] as $key1 => $value1) {
                    $model->reserved[$key1] = $value1;
                }
            }
        }

        if (isset($map['Url'])) {
            $model->url = $map['Url'];
        }

        return $model;
    }
}
