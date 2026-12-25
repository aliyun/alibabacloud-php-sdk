<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Csas\V20230120\Models;

use AlibabaCloud\Dara\Model;

class DownloadControlHintConfig extends Model
{
    /**
     * @var DownloadControlHintText
     */
    public $blockTextEn;

    /**
     * @var DownloadControlHintText
     */
    public $blockTextZh;
    protected $_name = [
        'blockTextEn' => 'BlockTextEn',
        'blockTextZh' => 'BlockTextZh',
    ];

    public function validate()
    {
        if (null !== $this->blockTextEn) {
            $this->blockTextEn->validate();
        }
        if (null !== $this->blockTextZh) {
            $this->blockTextZh->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->blockTextEn) {
            $res['BlockTextEn'] = null !== $this->blockTextEn ? $this->blockTextEn->toArray($noStream) : $this->blockTextEn;
        }

        if (null !== $this->blockTextZh) {
            $res['BlockTextZh'] = null !== $this->blockTextZh ? $this->blockTextZh->toArray($noStream) : $this->blockTextZh;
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
        if (isset($map['BlockTextEn'])) {
            $model->blockTextEn = DownloadControlHintText::fromMap($map['BlockTextEn']);
        }

        if (isset($map['BlockTextZh'])) {
            $model->blockTextZh = DownloadControlHintText::fromMap($map['BlockTextZh']);
        }

        return $model;
    }
}
