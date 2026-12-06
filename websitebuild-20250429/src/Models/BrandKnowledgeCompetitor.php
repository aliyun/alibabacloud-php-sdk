<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeCompetitor extends Model
{
    /**
     * @var string[]
     */
    public $identifierList;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $url;
    protected $_name = [
        'identifierList' => 'IdentifierList',
        'name' => 'Name',
        'url' => 'Url',
    ];

    public function validate()
    {
        if (\is_array($this->identifierList)) {
            Model::validateArray($this->identifierList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->identifierList) {
            if (\is_array($this->identifierList)) {
                $res['IdentifierList'] = [];
                $n1 = 0;
                foreach ($this->identifierList as $item1) {
                    $res['IdentifierList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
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
        if (isset($map['IdentifierList'])) {
            if (!empty($map['IdentifierList'])) {
                $model->identifierList = [];
                $n1 = 0;
                foreach ($map['IdentifierList'] as $item1) {
                    $model->identifierList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Url'])) {
            $model->url = $map['Url'];
        }

        return $model;
    }
}
