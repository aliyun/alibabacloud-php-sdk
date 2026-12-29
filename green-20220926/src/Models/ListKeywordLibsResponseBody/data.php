<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Green\V20220926\Models\ListKeywordLibsResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var bool
     */
    public $distanceEnabled;

    /**
     * @var int
     */
    public $distanceValue;

    /**
     * @var string
     */
    public $gmtModified;

    /**
     * @var string
     */
    public $keywordCount;

    /**
     * @var string
     */
    public $libId;

    /**
     * @var string
     */
    public $libName;

    /**
     * @var string
     */
    public $matchMode;

    /**
     * @var string[]
     */
    public $preprocessList;

    /**
     * @var string
     */
    public $serviceCodes;

    /**
     * @var string
     */
    public $uid;
    protected $_name = [
        'distanceEnabled' => 'DistanceEnabled',
        'distanceValue' => 'DistanceValue',
        'gmtModified' => 'GmtModified',
        'keywordCount' => 'KeywordCount',
        'libId' => 'LibId',
        'libName' => 'LibName',
        'matchMode' => 'MatchMode',
        'preprocessList' => 'PreprocessList',
        'serviceCodes' => 'ServiceCodes',
        'uid' => 'Uid',
    ];

    public function validate()
    {
        if (\is_array($this->preprocessList)) {
            Model::validateArray($this->preprocessList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->distanceEnabled) {
            $res['DistanceEnabled'] = $this->distanceEnabled;
        }

        if (null !== $this->distanceValue) {
            $res['DistanceValue'] = $this->distanceValue;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
        }

        if (null !== $this->keywordCount) {
            $res['KeywordCount'] = $this->keywordCount;
        }

        if (null !== $this->libId) {
            $res['LibId'] = $this->libId;
        }

        if (null !== $this->libName) {
            $res['LibName'] = $this->libName;
        }

        if (null !== $this->matchMode) {
            $res['MatchMode'] = $this->matchMode;
        }

        if (null !== $this->preprocessList) {
            if (\is_array($this->preprocessList)) {
                $res['PreprocessList'] = [];
                $n1 = 0;
                foreach ($this->preprocessList as $item1) {
                    $res['PreprocessList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->serviceCodes) {
            $res['ServiceCodes'] = $this->serviceCodes;
        }

        if (null !== $this->uid) {
            $res['Uid'] = $this->uid;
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
        if (isset($map['DistanceEnabled'])) {
            $model->distanceEnabled = $map['DistanceEnabled'];
        }

        if (isset($map['DistanceValue'])) {
            $model->distanceValue = $map['DistanceValue'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
        }

        if (isset($map['KeywordCount'])) {
            $model->keywordCount = $map['KeywordCount'];
        }

        if (isset($map['LibId'])) {
            $model->libId = $map['LibId'];
        }

        if (isset($map['LibName'])) {
            $model->libName = $map['LibName'];
        }

        if (isset($map['MatchMode'])) {
            $model->matchMode = $map['MatchMode'];
        }

        if (isset($map['PreprocessList'])) {
            if (!empty($map['PreprocessList'])) {
                $model->preprocessList = [];
                $n1 = 0;
                foreach ($map['PreprocessList'] as $item1) {
                    $model->preprocessList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ServiceCodes'])) {
            $model->serviceCodes = $map['ServiceCodes'];
        }

        if (isset($map['Uid'])) {
            $model->uid = $map['Uid'];
        }

        return $model;
    }
}
