<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListLogicalTablesRequest;

use AlibabaCloud\Dara\Model;

class query extends Model
{
    /**
     * @var int[]
     */
    public $dataDomainIds;

    /**
     * @var string[]
     */
    public $devStatuses;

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

    /**
     * @var string[]
     */
    public $subTypes;

    /**
     * @var string
     */
    public $tableType;
    protected $_name = [
        'dataDomainIds' => 'DataDomainIds',
        'devStatuses' => 'DevStatuses',
        'keyword' => 'Keyword',
        'page' => 'Page',
        'pageSize' => 'PageSize',
        'periodTypes' => 'PeriodTypes',
        'subTypes' => 'SubTypes',
        'tableType' => 'TableType',
    ];

    public function validate()
    {
        if (\is_array($this->dataDomainIds)) {
            Model::validateArray($this->dataDomainIds);
        }
        if (\is_array($this->devStatuses)) {
            Model::validateArray($this->devStatuses);
        }
        if (\is_array($this->periodTypes)) {
            Model::validateArray($this->periodTypes);
        }
        if (\is_array($this->subTypes)) {
            Model::validateArray($this->subTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataDomainIds) {
            if (\is_array($this->dataDomainIds)) {
                $res['DataDomainIds'] = [];
                $n1 = 0;
                foreach ($this->dataDomainIds as $item1) {
                    $res['DataDomainIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->devStatuses) {
            if (\is_array($this->devStatuses)) {
                $res['DevStatuses'] = [];
                $n1 = 0;
                foreach ($this->devStatuses as $item1) {
                    $res['DevStatuses'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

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

        if (null !== $this->subTypes) {
            if (\is_array($this->subTypes)) {
                $res['SubTypes'] = [];
                $n1 = 0;
                foreach ($this->subTypes as $item1) {
                    $res['SubTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->tableType) {
            $res['TableType'] = $this->tableType;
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
        if (isset($map['DataDomainIds'])) {
            if (!empty($map['DataDomainIds'])) {
                $model->dataDomainIds = [];
                $n1 = 0;
                foreach ($map['DataDomainIds'] as $item1) {
                    $model->dataDomainIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['DevStatuses'])) {
            if (!empty($map['DevStatuses'])) {
                $model->devStatuses = [];
                $n1 = 0;
                foreach ($map['DevStatuses'] as $item1) {
                    $model->devStatuses[$n1] = $item1;
                    ++$n1;
                }
            }
        }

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

        if (isset($map['SubTypes'])) {
            if (!empty($map['SubTypes'])) {
                $model->subTypes = [];
                $n1 = 0;
                foreach ($map['SubTypes'] as $item1) {
                    $model->subTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['TableType'])) {
            $model->tableType = $map['TableType'];
        }

        return $model;
    }
}
