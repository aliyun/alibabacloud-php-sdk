<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;

class ModifySQLCatalogProfileShrinkRequest extends Model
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
     * @var string
     */
    public $manualProfileShrink;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $tagsShrink;

    /**
     * @var string
     */
    public $templateId;
    protected $_name = [
        'DBInstanceId' => 'DBInstanceId',
        'expectedProfileVersion' => 'ExpectedProfileVersion',
        'manualProfileShrink' => 'ManualProfile',
        'regionId' => 'RegionId',
        'tagsShrink' => 'Tags',
        'templateId' => 'TemplateId',
    ];

    public function validate()
    {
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

        if (null !== $this->manualProfileShrink) {
            $res['ManualProfile'] = $this->manualProfileShrink;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->tagsShrink) {
            $res['Tags'] = $this->tagsShrink;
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
            $model->manualProfileShrink = $map['ManualProfile'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['Tags'])) {
            $model->tagsShrink = $map['Tags'];
        }

        if (isset($map['TemplateId'])) {
            $model->templateId = $map['TemplateId'];
        }

        return $model;
    }
}
