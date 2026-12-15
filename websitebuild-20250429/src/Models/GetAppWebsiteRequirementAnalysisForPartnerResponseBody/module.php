<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppWebsiteRequirementAnalysisForPartnerResponseBody;

use AlibabaCloud\Dara\Model;

class module extends Model
{
    /**
     * @var string
     */
    public $analysisDetail;

    /**
     * @var string
     */
    public $analysisStatus;

    /**
     * @var string
     */
    public $inputRevision;
    protected $_name = [
        'analysisDetail' => 'AnalysisDetail',
        'analysisStatus' => 'AnalysisStatus',
        'inputRevision' => 'InputRevision',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analysisDetail) {
            $res['AnalysisDetail'] = $this->analysisDetail;
        }

        if (null !== $this->analysisStatus) {
            $res['AnalysisStatus'] = $this->analysisStatus;
        }

        if (null !== $this->inputRevision) {
            $res['InputRevision'] = $this->inputRevision;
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
        if (isset($map['AnalysisDetail'])) {
            $model->analysisDetail = $map['AnalysisDetail'];
        }

        if (isset($map['AnalysisStatus'])) {
            $model->analysisStatus = $map['AnalysisStatus'];
        }

        if (isset($map['InputRevision'])) {
            $model->inputRevision = $map['InputRevision'];
        }

        return $model;
    }
}
