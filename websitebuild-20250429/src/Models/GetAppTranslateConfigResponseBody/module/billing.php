<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppTranslateConfigResponseBody\module;

use AlibabaCloud\Dara\Model;

class billing extends Model
{
    /**
     * @var int
     */
    public $maxLanguageCount;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var bool
     */
    public $shouldCharge;

    /**
     * @var string[]
     */
    public $unlockedLanguages;
    protected $_name = [
        'maxLanguageCount' => 'MaxLanguageCount',
        'mode' => 'Mode',
        'shouldCharge' => 'ShouldCharge',
        'unlockedLanguages' => 'UnlockedLanguages',
    ];

    public function validate()
    {
        if (\is_array($this->unlockedLanguages)) {
            Model::validateArray($this->unlockedLanguages);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->maxLanguageCount) {
            $res['MaxLanguageCount'] = $this->maxLanguageCount;
        }

        if (null !== $this->mode) {
            $res['Mode'] = $this->mode;
        }

        if (null !== $this->shouldCharge) {
            $res['ShouldCharge'] = $this->shouldCharge;
        }

        if (null !== $this->unlockedLanguages) {
            if (\is_array($this->unlockedLanguages)) {
                $res['UnlockedLanguages'] = [];
                $n1 = 0;
                foreach ($this->unlockedLanguages as $item1) {
                    $res['UnlockedLanguages'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['MaxLanguageCount'])) {
            $model->maxLanguageCount = $map['MaxLanguageCount'];
        }

        if (isset($map['Mode'])) {
            $model->mode = $map['Mode'];
        }

        if (isset($map['ShouldCharge'])) {
            $model->shouldCharge = $map['ShouldCharge'];
        }

        if (isset($map['UnlockedLanguages'])) {
            if (!empty($map['UnlockedLanguages'])) {
                $model->unlockedLanguages = [];
                $n1 = 0;
                foreach ($map['UnlockedLanguages'] as $item1) {
                    $model->unlockedLanguages[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
