<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricUnitListResponseBody\result;

use AlibabaCloud\Dara\Model;

class description extends Model
{
    /**
     * @var string
     */
    public $cn;

    /**
     * @var string
     */
    public $displayNameCn;

    /**
     * @var string
     */
    public $en;
    protected $_name = [
        'cn' => 'Cn',
        'displayNameCn' => 'DisplayNameCn',
        'en' => 'En',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cn) {
            $res['Cn'] = $this->cn;
        }

        if (null !== $this->displayNameCn) {
            $res['DisplayNameCn'] = $this->displayNameCn;
        }

        if (null !== $this->en) {
            $res['En'] = $this->en;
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
        if (isset($map['Cn'])) {
            $model->cn = $map['Cn'];
        }

        if (isset($map['DisplayNameCn'])) {
            $model->displayNameCn = $map['DisplayNameCn'];
        }

        if (isset($map['En'])) {
            $model->en = $map['En'];
        }

        return $model;
    }
}
