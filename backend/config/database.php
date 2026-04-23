<?php
class Database {
    private $connectionString;
    private $databaseName;
    private $manager;
    
    public function __construct() {
        $this->connectionString = getenv('MONGODB_URI') ?: 'mongodb://localhost:27017';
        $this->databaseName = getenv('MONGODB_DATABASE') ?: 'blognest';

        try {
            $this->manager = new MongoDB\Driver\Manager($this->connectionString);
        } catch (Exception $e) {
            http_response_code(500);
            die(json_encode(['success' => false, 'message' => 'DB connection failed: ' . $e->getMessage()]));
        }
    }
    
    public function getManager() { return $this->manager; }
    public function getDatabaseName() { return $this->databaseName; }
    
    public function getUsersCollection() { return $this->databaseName . '.users'; }
    public function getPostsCollection() { return $this->databaseName . '.posts'; }
    public function getCommentsCollection() { return $this->databaseName . '.comments'; }
    public function getLikesCollection() { return $this->databaseName . '.likes'; }
    public function getFollowersCollection() { return $this->databaseName . '.followers'; }
    public function getViewsCollection() { return $this->databaseName . '.views'; }
    
    public function insertOne($collection, $document) {
        $bulk = new MongoDB\Driver\BulkWrite;
        $id = $bulk->insert($document);
        $this->manager->executeBulkWrite($collection, $bulk);
        return $id;
    }
    
    public function find($collection, $filter = [], $options = []) {
        $query = new MongoDB\Driver\Query($filter, $options);
        return $this->manager->executeQuery($collection, $query);
    }
    
    public function findOne($collection, $filter = []) {
        $query = new MongoDB\Driver\Query($filter, ['limit' => 1]);
        $cursor = $this->manager->executeQuery($collection, $query);
        $results = iterator_to_array($cursor);
        return $results[0] ?? null;
    }
    
    public function updateOne($collection, $filter, $update) {
        $bulk = new MongoDB\Driver\BulkWrite;
        $bulk->update($filter, $update, ['multi' => false]);
        return $this->manager->executeBulkWrite($collection, $bulk);
    }
    
    public function deleteOne($collection, $filter) {
        $bulk = new MongoDB\Driver\BulkWrite;
        $bulk->delete($filter, ['limit' => 1]);
        return $this->manager->executeBulkWrite($collection, $bulk);
    }
    
    public function countDocuments($collection, $filter = []) {
        $command = new MongoDB\Driver\Command(['count' => explode('.', $collection)[1], 'query' => $filter]);
        $result = $this->manager->executeCommand($this->databaseName, $command);
        return current($result->toArray())->n;
    }
}

$database = new Database();
$db = $database;
?>
