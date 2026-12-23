<?php
namespace model;

/**
 * Classe métier représentant un matériel EPI
 * @author Groupe Model (Orlane, Gatlin, Mareme)
 * @version 20241205
 */
class Material implements \JsonSerializable {

    private ?int $id;
    private ?string $date;
    private string $marking;
    private ?string $distinctiveSign;
    private ?string $serviceDate;
    private ?string $acquisitionDate;
    private int $groupNumber;
    private bool $isLost;
    private bool $isReformed;
    private ?int $modelId;
    private ?int $userId;

    // Champs de jointure (non persistés, remplis par le DAO)
    private ?string $modelName = null;
    private ?string $typeName = null;
    private ?string $manufacturerName = null;
    private ?string $userFullName = null;

    public function __construct(
        string $marking = '',
        ?string $date = null,
        ?string $distinctive_sign = null,
        ?string $service_date = null,
        ?string $acquisition_date = null,
        int $group_number = 0,
        bool $is_lost = false,
        bool $is_reformed = false,
        ?int $model_id = null,
        ?int $user_id = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->marking = $marking;
        $this->date = $date;
        $this->distinctiveSign = $distinctive_sign;
        $this->serviceDate = $service_date;
        $this->acquisitionDate = $acquisition_date;
        $this->groupNumber = $group_number;
        $this->isLost = $is_lost;
        $this->isReformed = $is_reformed;
        $this->modelId = $model_id;
        $this->userId = $user_id;
    }

    public function jsonSerialize() {
        return array(
            'id' => $this->id,
            'date' => $this->date,
            'marking' => $this->marking,
            'distinctive_sign' => $this->distinctiveSign,
            'service_date' => $this->serviceDate,
            'acquisition_date' => $this->acquisitionDate,
            'group_number' => $this->groupNumber,
            'is_lost' => $this->isLost,
            'is_reformed' => $this->isReformed,
            'model_id' => $this->modelId,
            'user_id' => $this->userId
        );
    }

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getDate() { return $this->date; }
    public function getMarking() { return $this->marking; }
    public function getDistinctiveSign() { return $this->distinctiveSign; }
    public function getServiceDate() { return $this->serviceDate; }
    public function getAcquisitionDate() { return $this->acquisitionDate; }
    public function getGroupNumber() { return $this->groupNumber; }
    public function isLost() { return $this->isLost; }
    public function isReformed() { return $this->isReformed; }
    public function getModelId() { return $this->modelId; }
    public function getUserId() { return $this->userId; }

    public function setMarking($v) { $this->marking = $v; }
    public function setDate($v) { $this->date = $v; }
    public function setDistinctiveSign($v) { $this->distinctiveSign = $v; }
    public function setServiceDate($v) { $this->serviceDate = $v; }
    public function setAcquisitionDate($v) { $this->acquisitionDate = $v; }
    public function setGroupNumber($v) { $this->groupNumber = $v; }
    public function setIsLost($v) { $this->isLost = $v; }
    public function setIsReformed($v) { $this->isReformed = $v; }
    public function setModelId($v) { $this->modelId = $v; }
    public function setUserId($v) { $this->userId = $v; }

    public function setModelName($v) { $this->modelName = $v; }
    public function getModelName() { return $this->modelName; }
    public function setTypeName($v) { $this->typeName = $v; }
    public function getTypeName() { return $this->typeName; }
    public function setManufacturerName($v) { $this->manufacturerName = $v; }
    public function getManufacturerName() { return $this->manufacturerName; }
    public function setUserFullName($v) { $this->userFullName = $v; }
    public function getUserFullName() { return $this->userFullName; }
}