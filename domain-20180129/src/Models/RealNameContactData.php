<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Domain\V20180129\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Domain\V20180129\Models\RealNameContactData\contactor;
use AlibabaCloud\SDK\Domain\V20180129\Models\RealNameContactData\productContacts;
use AlibabaCloud\SDK\Domain\V20180129\Models\RealNameContactData\realNameCredentials;
use AlibabaCloud\SDK\Domain\V20180129\Models\RealNameContactData\realNameEvidence;

class RealNameContactData extends Model
{
    /**
     * @var contactor
     */
    public $contactor;

    /**
     * @var string
     */
    public $key;

    /**
     * @var productContacts[]
     */
    public $productContacts;

    /**
     * @var realNameCredentials[]
     */
    public $realNameCredentials;

    /**
     * @var realNameEvidence
     */
    public $realNameEvidence;
    protected $_name = [
        'contactor' => 'Contactor',
        'key' => 'Key',
        'productContacts' => 'ProductContacts',
        'realNameCredentials' => 'RealNameCredentials',
        'realNameEvidence' => 'RealNameEvidence',
    ];

    public function validate()
    {
        if (null !== $this->contactor) {
            $this->contactor->validate();
        }
        if (\is_array($this->productContacts)) {
            Model::validateArray($this->productContacts);
        }
        if (\is_array($this->realNameCredentials)) {
            Model::validateArray($this->realNameCredentials);
        }
        if (null !== $this->realNameEvidence) {
            $this->realNameEvidence->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->contactor) {
            $res['Contactor'] = null !== $this->contactor ? $this->contactor->toArray($noStream) : $this->contactor;
        }

        if (null !== $this->key) {
            $res['Key'] = $this->key;
        }

        if (null !== $this->productContacts) {
            if (\is_array($this->productContacts)) {
                $res['ProductContacts'] = [];
                $n1 = 0;
                foreach ($this->productContacts as $item1) {
                    $res['ProductContacts'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->realNameCredentials) {
            if (\is_array($this->realNameCredentials)) {
                $res['RealNameCredentials'] = [];
                $n1 = 0;
                foreach ($this->realNameCredentials as $item1) {
                    $res['RealNameCredentials'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->realNameEvidence) {
            $res['RealNameEvidence'] = null !== $this->realNameEvidence ? $this->realNameEvidence->toArray($noStream) : $this->realNameEvidence;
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
        if (isset($map['Contactor'])) {
            $model->contactor = contactor::fromMap($map['Contactor']);
        }

        if (isset($map['Key'])) {
            $model->key = $map['Key'];
        }

        if (isset($map['ProductContacts'])) {
            if (!empty($map['ProductContacts'])) {
                $model->productContacts = [];
                $n1 = 0;
                foreach ($map['ProductContacts'] as $item1) {
                    $model->productContacts[$n1] = productContacts::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RealNameCredentials'])) {
            if (!empty($map['RealNameCredentials'])) {
                $model->realNameCredentials = [];
                $n1 = 0;
                foreach ($map['RealNameCredentials'] as $item1) {
                    $model->realNameCredentials[$n1] = realNameCredentials::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RealNameEvidence'])) {
            $model->realNameEvidence = realNameEvidence::fromMap($map['RealNameEvidence']);
        }

        return $model;
    }
}
