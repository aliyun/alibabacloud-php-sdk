<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class UpdateAlertRuleTemplateArmsSyncRequest extends Model
{
    /**
     * @var string
     */
    public $lang;

    /**
     * @var string
     */
    public $syncRegionId;
    protected $_name = [
        'lang' => 'lang',
        'syncRegionId' => 'syncRegionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->lang) {
            $res['lang'] = $this->lang;
        }

        if (null !== $this->syncRegionId) {
            $res['syncRegionId'] = $this->syncRegionId;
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
        if (isset($map['lang'])) {
            $model->lang = $map['lang'];
        }

        if (isset($map['syncRegionId'])) {
            $model->syncRegionId = $map['syncRegionId'];
        }

        return $model;
    }
}
