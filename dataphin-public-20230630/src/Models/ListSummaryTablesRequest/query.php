<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListSummaryTablesRequest;

use AlibabaCloud\Dara\Model;

class query extends Model
{
    /**
     * @var string
     */
    public $keyword;

    /**
     * @var int
     */
    public $page;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string[]
     */
    public $periodTypes;
    protected $_name = [
        'keyword' => 'Keyword',
        'page' => 'Page',
        'pageSize' => 'PageSize',
        'periodTypes' => 'PeriodTypes',
    ];

    public function validate()
    {
        if (\is_array($this->periodTypes)) {
            Model::validateArray($this->periodTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->keyword) {
            $res['Keyword'] = $this->keyword;
        }

        if (null !== $this->page) {
            $res['Page'] = $this->page;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->periodTypes) {
            if (\is_array($this->periodTypes)) {
                $res['PeriodTypes'] = [];
                $n1 = 0;
                foreach ($this->periodTypes as $item1) {
                    $res['PeriodTypes'][$n1] = $item1;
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
        if (isset($map['Keyword'])) {
            $model->keyword = $map['Keyword'];
        }

        if (isset($map['Page'])) {
            $model->page = $map['Page'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['PeriodTypes'])) {
            if (!empty($map['PeriodTypes'])) {
                $model->periodTypes = [];
                $n1 = 0;
                foreach ($map['PeriodTypes'] as $item1) {
                    $model->periodTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
