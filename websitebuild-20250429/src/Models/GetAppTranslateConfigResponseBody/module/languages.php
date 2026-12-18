<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppTranslateConfigResponseBody\module;

use AlibabaCloud\Dara\Model;

class languages extends Model
{
    /**
     * @var string[]
     */
    public $aliases;

    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $englishName;

    /**
     * @var bool
     */
    public $isCommon;

    /**
     * @var string
     */
    public $nativeName;

    /**
     * @var string
     */
    public $zhName;
    protected $_name = [
        'aliases' => 'Aliases',
        'code' => 'Code',
        'englishName' => 'EnglishName',
        'isCommon' => 'IsCommon',
        'nativeName' => 'NativeName',
        'zhName' => 'ZhName',
    ];

    public function validate()
    {
        if (\is_array($this->aliases)) {
            Model::validateArray($this->aliases);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aliases) {
            if (\is_array($this->aliases)) {
                $res['Aliases'] = [];
                $n1 = 0;
                foreach ($this->aliases as $item1) {
                    $res['Aliases'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->code) {
            $res['Code'] = $this->code;
        }

        if (null !== $this->englishName) {
            $res['EnglishName'] = $this->englishName;
        }

        if (null !== $this->isCommon) {
            $res['IsCommon'] = $this->isCommon;
        }

        if (null !== $this->nativeName) {
            $res['NativeName'] = $this->nativeName;
        }

        if (null !== $this->zhName) {
            $res['ZhName'] = $this->zhName;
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
        if (isset($map['Aliases'])) {
            if (!empty($map['Aliases'])) {
                $model->aliases = [];
                $n1 = 0;
                foreach ($map['Aliases'] as $item1) {
                    $model->aliases[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['EnglishName'])) {
            $model->englishName = $map['EnglishName'];
        }

        if (isset($map['IsCommon'])) {
            $model->isCommon = $map['IsCommon'];
        }

        if (isset($map['NativeName'])) {
            $model->nativeName = $map['NativeName'];
        }

        if (isset($map['ZhName'])) {
            $model->zhName = $map['ZhName'];
        }

        return $model;
    }
}
