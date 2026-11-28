<?php

class Extracurricular
{
  private $pdo;

  public function __construct($pdo)
  {
    $this->pdo = $pdo;
  }

  public function getAll()
  {
    $stmt = $this->pdo->query("SELECT * FROM extracurriculars ORDER BY name ASC");
    return $stmt->fetchAll();
  }

  public function getById($id)
  {
    $stmt = $this->pdo->prepare("SELECT * FROM extracurriculars WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch();
  }

  public function store(array $data)
  {
    $query = "INSERT INTO extracurriculars (name, description, coach, schedule, image)
              VALUES (:name, :description, :coach, :schedule, :image)";
    $stmt = $this->pdo->prepare($query);
    return $stmt->execute([
      'name'        => $data['name'],
      'description' => $data['description'],
      'coach'       => $data['coach'],
      'schedule'    => $data['schedule'],
      'image'       => $data['image'],
    ]);
  }

  public function update(array $data)
  {
    $params = [
      'name'        => $data['name'],
      'description' => $data['description'],
      'coach'       => $data['coach'],
      'schedule'    => $data['schedule'],
      'id'          => $data['id'],
    ];

    if ($data['image'] !== null) {
      $query = "UPDATE extracurriculars SET name = :name, description = :description,
                coach = :coach, schedule = :schedule, image = :image WHERE id = :id";
      $params['image'] = $data['image'];
    } else {
      $query = "UPDATE extracurriculars SET name = :name, description = :description,
                coach = :coach, schedule = :schedule WHERE id = :id";
    }
    $stmt = $this->pdo->prepare($query);
    return $stmt->execute($params);
  }

  public function delete($id)
  {
    $stmt = $this->pdo->prepare("DELETE FROM extracurriculars WHERE id = :id");
    return $stmt->execute(['id' => $id]);
  }
}
