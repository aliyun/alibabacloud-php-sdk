<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentProgressResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentProgressResponseBody\data\progressDesc;

class data extends Model
{
    /**
     * @var int
     */
    public $gmtCreateTimeStamp;

    /**
     * @var string
     */
    public $phdVid;

    /**
     * @var progressDesc
     */
    public $progressDesc;
    protected $_name = [
        'gmtCreateTimeStamp' => 'GmtCreateTimeStamp',
        'phdVid' => 'PhdVid',
        'progressDesc' => 'ProgressDesc',
    ];

    public function validate()
    {
        if (null !== $this->progressDesc) {
            $this->progressDesc->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->gmtCreateTimeStamp) {
            $res['GmtCreateTimeStamp'] = $this->gmtCreateTimeStamp;
        }

        if (null !== $this->phdVid) {
            $res['PhdVid'] = $this->phdVid;
        }

        if (null !== $this->progressDesc) {
            $res['ProgressDesc'] = null !== $this->progressDesc ? $this->progressDesc->toArray($noStream) : $this->progressDesc;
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
        if (isset($map['GmtCreateTimeStamp'])) {
            $model->gmtCreateTimeStamp = $map['GmtCreateTimeStamp'];
        }

        if (isset($map['PhdVid'])) {
            $model->phdVid = $map['PhdVid'];
        }

        if (isset($map['ProgressDesc'])) {
            $model->progressDesc = progressDesc::fromMap($map['ProgressDesc']);
        }

        return $model;
    }
}
