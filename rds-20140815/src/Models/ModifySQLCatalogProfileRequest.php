<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;

class ModifySQLCatalogProfileRequest extends Model
{
    /**
     * @var string
     */
    public $DBInstanceId;

    /**
     * @var int
     */
    public $expectedProfileVersion;

    /**
     * @var mixed[]
     */
    public $manualProfile;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string[]
     */
    public $tags;

    /**
     * @var string
     */
    public $templateId;
    protected $_name = [
        'DBInstanceId' => 'DBInstanceId',
        'expectedProfileVersion' => 'ExpectedProfileVersion',
        'manualProfile' => 'ManualProfile',
        'regionId' => 'RegionId',
        'tags' => 'Tags',
        'templateId' => 'TemplateId',
    ];

    public function validate()
    {
        if (\is_array($this->manualProfile)) {
            Model::validateArray($this->manualProfile);
        }
        if (\is_array($this->tags)) {
            Model::validateArray($this->tags);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->DBInstanceId) {
            $res['DBInstanceId'] = $this->DBInstanceId;
        }

        if (null !== $this->expectedProfileVersion) {
            $res['ExpectedProfileVersion'] = $this->expectedProfileVersion;
        }

        if (null !== $this->manualProfile) {
            if (\is_array($this->manualProfile)) {
                $res['ManualProfile'] = [];
                foreach ($this->manualProfile as $key1 => $value1) {
                    $res['ManualProfile'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->tags) {
            if (\is_array($this->tags)) {
                $res['Tags'] = [];
                $n1 = 0;
                foreach ($this->tags as $item1) {
                    $res['Tags'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->templateId) {
            $res['TemplateId'] = $this->templateId;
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
        if (isset($map['DBInstanceId'])) {
            $model->DBInstanceId = $map['DBInstanceId'];
        }

        if (isset($map['ExpectedProfileVersion'])) {
            $model->expectedProfileVersion = $map['ExpectedProfileVersion'];
        }

        if (isset($map['ManualProfile'])) {
            if (!empty($map['ManualProfile'])) {
                $model->manualProfile = [];
                foreach ($map['ManualProfile'] as $key1 => $value1) {
                    $model->manualProfile[$key1] = $value1;
                }
            }
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['Tags'])) {
            if (!empty($map['Tags'])) {
                $model->tags = [];
                $n1 = 0;
                foreach ($map['Tags'] as $item1) {
                    $model->tags[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['TemplateId'])) {
            $model->templateId = $map['TemplateId'];
        }

        return $model;
    }
}
