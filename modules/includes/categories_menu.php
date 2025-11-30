<?php  
 $category = izy::getAll("SELECT A.id, A.name, A.parent_id, CONCAT(B.name, ' - ') as parentcategory
    FROM tb_catproducts A LEFT JOIN tb_catproducts B ON A.parent_id = B.id
    WHERE (SELECT COUNT(C.id) FROM tb_catproducts C WHERE A.id = C.parent_id ) = 0
    ORDER BY B.name ASC, A.name ASC");



?>