<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListDerivedIndexRequest;

use AlibabaCloud\Dara\Model;

class derivedIndexFilterCriteria extends Model
{
    /**
     * @var string[]
     */
    public $atomicIndexId;

    /**
     * @var string[]
     */
    public $bizConditionId;

    /**
     * @var string[]
     */
    public $bizOwnerId;

    /**
     * @var string[]
     */
    public $computeType;

    /**
     * @var string[]
     */
    public $creator;

    /**
     * @var string[]
     */
    public $granularityId;

    /**
     * @var string[]
     */
    public $indexCatalog;

    /**
     * @var string[]
     */
    public $periodType;

    /**
     * @var string[]
     */
    public $statPeriod;

    /**
     * @var string[]
     */
    public $statusList;

    /**
     * @var string[]
     */
    public $summaryIds;

    /**
     * @var string[]
     */
    public $themeDomainId;
    protected $_name = [
        'atomicIndexId' => 'AtomicIndexId',
        'bizConditionId' => 'BizConditionId',
        'bizOwnerId' => 'BizOwnerId',
        'computeType' => 'ComputeType',
        'creator' => 'Creator',
        'granularityId' => 'GranularityId',
        'indexCatalog' => 'IndexCatalog',
        'periodType' => 'PeriodType',
        'statPeriod' => 'StatPeriod',
        'statusList' => 'StatusList',
        'summaryIds' => 'SummaryIds',
        'themeDomainId' => 'ThemeDomainId',
    ];

    public function validate()
    {
        if (\is_array($this->atomicIndexId)) {
            Model::validateArray($this->atomicIndexId);
        }
        if (\is_array($this->bizConditionId)) {
            Model::validateArray($this->bizConditionId);
        }
        if (\is_array($this->bizOwnerId)) {
            Model::validateArray($this->bizOwnerId);
        }
        if (\is_array($this->computeType)) {
            Model::validateArray($this->computeType);
        }
        if (\is_array($this->creator)) {
            Model::validateArray($this->creator);
        }
        if (\is_array($this->granularityId)) {
            Model::validateArray($this->granularityId);
        }
        if (\is_array($this->indexCatalog)) {
            Model::validateArray($this->indexCatalog);
        }
        if (\is_array($this->periodType)) {
            Model::validateArray($this->periodType);
        }
        if (\is_array($this->statPeriod)) {
            Model::validateArray($this->statPeriod);
        }
        if (\is_array($this->statusList)) {
            Model::validateArray($this->statusList);
        }
        if (\is_array($this->summaryIds)) {
            Model::validateArray($this->summaryIds);
        }
        if (\is_array($this->themeDomainId)) {
            Model::validateArray($this->themeDomainId);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->atomicIndexId) {
            if (\is_array($this->atomicIndexId)) {
                $res['AtomicIndexId'] = [];
                $n1 = 0;
                foreach ($this->atomicIndexId as $item1) {
                    $res['AtomicIndexId'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->bizConditionId) {
            if (\is_array($this->bizConditionId)) {
                $res['BizConditionId'] = [];
                $n1 = 0;
                foreach ($this->bizConditionId as $item1) {
                    $res['BizConditionId'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->bizOwnerId) {
            if (\is_array($this->bizOwnerId)) {
                $res['BizOwnerId'] = [];
                $n1 = 0;
                foreach ($this->bizOwnerId as $item1) {
                    $res['BizOwnerId'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->computeType) {
            if (\is_array($this->computeType)) {
                $res['ComputeType'] = [];
                $n1 = 0;
                foreach ($this->computeType as $item1) {
                    $res['ComputeType'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->creator) {
            if (\is_array($this->creator)) {
                $res['Creator'] = [];
                $n1 = 0;
                foreach ($this->creator as $item1) {
                    $res['Creator'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->granularityId) {
            if (\is_array($this->granularityId)) {
                $res['GranularityId'] = [];
                $n1 = 0;
                foreach ($this->granularityId as $item1) {
                    $res['GranularityId'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->indexCatalog) {
            if (\is_array($this->indexCatalog)) {
                $res['IndexCatalog'] = [];
                $n1 = 0;
                foreach ($this->indexCatalog as $item1) {
                    $res['IndexCatalog'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->periodType) {
            if (\is_array($this->periodType)) {
                $res['PeriodType'] = [];
                $n1 = 0;
                foreach ($this->periodType as $item1) {
                    $res['PeriodType'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->statPeriod) {
            if (\is_array($this->statPeriod)) {
                $res['StatPeriod'] = [];
                $n1 = 0;
                foreach ($this->statPeriod as $item1) {
                    $res['StatPeriod'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->statusList) {
            if (\is_array($this->statusList)) {
                $res['StatusList'] = [];
                $n1 = 0;
                foreach ($this->statusList as $item1) {
                    $res['StatusList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->summaryIds) {
            if (\is_array($this->summaryIds)) {
                $res['SummaryIds'] = [];
                $n1 = 0;
                foreach ($this->summaryIds as $item1) {
                    $res['SummaryIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->themeDomainId) {
            if (\is_array($this->themeDomainId)) {
                $res['ThemeDomainId'] = [];
                $n1 = 0;
                foreach ($this->themeDomainId as $item1) {
                    $res['ThemeDomainId'][$n1] = $item1;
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
        if (isset($map['AtomicIndexId'])) {
            if (!empty($map['AtomicIndexId'])) {
                $model->atomicIndexId = [];
                $n1 = 0;
                foreach ($map['AtomicIndexId'] as $item1) {
                    $model->atomicIndexId[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['BizConditionId'])) {
            if (!empty($map['BizConditionId'])) {
                $model->bizConditionId = [];
                $n1 = 0;
                foreach ($map['BizConditionId'] as $item1) {
                    $model->bizConditionId[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['BizOwnerId'])) {
            if (!empty($map['BizOwnerId'])) {
                $model->bizOwnerId = [];
                $n1 = 0;
                foreach ($map['BizOwnerId'] as $item1) {
                    $model->bizOwnerId[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ComputeType'])) {
            if (!empty($map['ComputeType'])) {
                $model->computeType = [];
                $n1 = 0;
                foreach ($map['ComputeType'] as $item1) {
                    $model->computeType[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Creator'])) {
            if (!empty($map['Creator'])) {
                $model->creator = [];
                $n1 = 0;
                foreach ($map['Creator'] as $item1) {
                    $model->creator[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['GranularityId'])) {
            if (!empty($map['GranularityId'])) {
                $model->granularityId = [];
                $n1 = 0;
                foreach ($map['GranularityId'] as $item1) {
                    $model->granularityId[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['IndexCatalog'])) {
            if (!empty($map['IndexCatalog'])) {
                $model->indexCatalog = [];
                $n1 = 0;
                foreach ($map['IndexCatalog'] as $item1) {
                    $model->indexCatalog[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['PeriodType'])) {
            if (!empty($map['PeriodType'])) {
                $model->periodType = [];
                $n1 = 0;
                foreach ($map['PeriodType'] as $item1) {
                    $model->periodType[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['StatPeriod'])) {
            if (!empty($map['StatPeriod'])) {
                $model->statPeriod = [];
                $n1 = 0;
                foreach ($map['StatPeriod'] as $item1) {
                    $model->statPeriod[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['StatusList'])) {
            if (!empty($map['StatusList'])) {
                $model->statusList = [];
                $n1 = 0;
                foreach ($map['StatusList'] as $item1) {
                    $model->statusList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SummaryIds'])) {
            if (!empty($map['SummaryIds'])) {
                $model->summaryIds = [];
                $n1 = 0;
                foreach ($map['SummaryIds'] as $item1) {
                    $model->summaryIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ThemeDomainId'])) {
            if (!empty($map['ThemeDomainId'])) {
                $model->themeDomainId = [];
                $n1 = 0;
                foreach ($map['ThemeDomainId'] as $item1) {
                    $model->themeDomainId[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
