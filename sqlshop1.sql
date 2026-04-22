/*!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.5.25-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: tshopautosite_1
-- ------------------------------------------------------
-- Server version	10.5.25-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `accounts`
--

DROP TABLE IF EXISTS `accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `accounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sub_id` int(11) DEFAULT 0,
  `type` text DEFAULT NULL,
  `type_category` text DEFAULT NULL,
  `username_post` text DEFAULT NULL,
  `detail` longtext DEFAULT NULL,
  `image` text DEFAULT NULL,
  `money` int(11) DEFAULT 0,
  `sale` int(11) NOT NULL DEFAULT 0,
  `fake` int(11) NOT NULL DEFAULT 0,
  `status` varchar(50) NOT NULL DEFAULT 'on',
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts`
--

LOCK TABLES `accounts` WRITE;
/*!40000 ALTER TABLE `accounts` DISABLE KEYS */;
INSERT INTO `accounts` (`id`, `sub_id`, `type`, `type_category`, `username_post`, `detail`, `image`, `money`, `sale`, `fake`, `status`, `created_at`, `updated_at`) VALUES (3,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"NSwr\\/FgIc02K2NnRnCKv3tUjuPzTrugsQcGYHBjxNuEMRP++vRqJlmPtLFAfoqZ6w+FdfaaxYAI5\\r\\ngRY+DlWAwGLaIlDqb2U04OB5ebX6GDihiGw4+lUO3xy8\\/olJjLS1O6HW7rRwb1\\/Wh+GF6Hidgr1k\\r\\n3w\\/V7qRTrIOV6rdwoLuzz\\/OoJK+GKb1ssM7qoedArmLOQUSqvaryyyUu7Hjy\\/\\/I0mSe9zHiajPaj\\r\\n9Tnf6Xr3u+7m74dWxmZzR9P4pqllQ8fAdMd3PkCabQzNcXmh8NyeRoBjjMS2TyPdi6SFSUGeib63\\r\\nEDbqRb4zygr+NCfBeMGcbNkn4\\/sGhyDcOtsF5A==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"J9uveQFrWXMFeg8chQVOK4ZJ9ajWUf7KE\\/n8eWkMxukpbgwwEITxLfFHifHHt5QTQ7CQKFgiuc2s\\r\\nyHTuy4RcUGz9sZeZwIwFysWHEaL90YusicSxqEmdbJQlg0IyMhywnzPJEn3owQedQQm7SBKEnHkk\\r\\n5nMwu+kNijdO+asHwALnCNmGcjv9mdEy0+UGXlWzMTf2wKWYm5nX1VtAj9irKeB+mSXUgR+JAH5v\\r\\naWq1ufKkkHZDXi3mKnjTSZoeJtzIR6+1V05TPXAT0yPffQB39HfpIadcnsnh4ZIjTp369T23sDzw\\r\\ntEyZXxADEo5X1vVbG8KGDSsk70irM4o\\/z\\/o8hQ==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(4,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"H+4lCJRcosedBIAYNwnSnWO0lwgIITlLG67MPkkGxE4lnK8OuSlF8QRDl8O9kLJwODsK7xRMRbiM\\r\\nN6n46XslV\\/em9qGlSfXxuIs55r927nOMTkUckMOp5gmHQD+D7twSXKPPBdcNjPtAaTNrM16fahQv\\r\\nPWUiRZ\\/olkOxMidHclVUzZI1HCjgIbQu9A9babYZMpeRErQc553k8G7Hu2L7u6H4vbqQkZXYbQK+\\r\\nu08IjMd1Va+GDQ+BozlR6xqk3uyI9bzqDgSAUBXKgaWOpi1TzjvzWuEueihB22vTWcS1s\\/WC5rE2\\r\\nukkJn6779+cOM5Hk0o5TdoGpjNhII3\\/yiSXrRA==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"D3xN3TVzC5e0ya8K3lxzyZhIHOEey9VRzmcUpx7w+uSPO4aQ72sJJPYRwblB2GZAGmQxwjOTaxZs\\r\\n3dkytkuCLQg3zrQNUE2\\/1i79hLwT+YhVeBn7\\/1lw0J1ecXDYAMSvvrDfr9n1tFLFqMCdgLLB8u0P\\r\\npcvpSaJcLP5idgUi4iUxr\\/MT7VCbBCivvwNn7wqqR+ThI90MCA00FwHwdYdlgfKoZW\\/5tLPWB6HO\\r\\nDhho4F7FzA1eOlFoyHoHE4o4qLmYvLeyduilyPfq6TcIEdmrlbx\\/h1mBzRD2v9Ya9Sg0dKesoUi2\\r\\nVymlShTxmDEgbFh3QniJ0LBJGPprN3\\/QcUgEYw==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(5,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"GCgzSCJdGgIbfn0S4x3H3Oqee138WA0YPlA4rPXmD0YVMpsh3rBwv\\/Oxx72UG9n0Q+ATvjmvEJp0\\r\\nOJHgGaCQl8xpFwpjxWt0Uh3gETMTcBvlVClkDEYw8jgxNWKXqHltmhK0fyTkd1BamubNIMhsbk1x\\r\\nSwnbxKUcEf7rhYdPQXJ4D+Y7oRPPvJGMP0ukWc8LQkyb8hZWrnZlinIQQqswYwvkcltFzEbUb09T\\r\\nO\\/pCkOyVZhmv18YY4ltXrzhYvXlZoaAd37agAZ6O4QNNTJwLihfBzr\\/upM+LhzvkQTQt3mQ7aPUA\\r\\nQBUjJAILO\\/QjNVK0bztmzS7Elyp4fmcdl1ebkA==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"Hno8HeJQeSEXloOM\\/K0sfex3NpYCuJeG\\/j1xg97THo58iivBD21Ydy8TfN2Nag8BTFcqCcozL7BO\\r\\nYvveFzVCi4j+NSIjm+2n6dEqnQTeytEfJz2GdNSZSHv\\/0z1j8cnmY+NFYwxfZAHAgbtAbR19jMpd\\r\\nAdwew+Q+BedXtkP2X\\/dZ4BsY4JVjo\\/dHn7Ls9g8ntj+0GwkULdE62Gp3Y99WZUGc7yqV4TUrix49\\r\\nXBBhhLskXsmluzlnYksG986C6CiBqcDnVoOJ0aEhM58GEDyL6EAcTCe8jzRVXtkWxTnJN0hLU9fi\\r\\nSOsOmCFrBuPsSM6vZqDTTEyn7IkqyGOorKzaPA==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(6,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"S+ZRMBn3xG+U7Fl6q27DOVuoBAa7WgY\\/2Mfx\\/Bzg3tTjaGjAuSQICmzjAfKGAGsMvizx+wWBsIuz\\r\\nAM1oZPC8SsnpLFivF0X3j6zi07acfcTDAyH5pn0aE\\/5nX8Uw\\/S+lcUAQrdEpgy6rzsEulC5gYx+s\\r\\nOAxC26i79y0EsdrgIERCBh38Zy3eJEEZd\\/pACH8smtKErfIZXJxU+1XX05V34oP+G6EdmTPJVwCT\\r\\nxfB1Y9ReZmZNCO4lhejeceeTQCrR9rlFm2rlSBdwE0IPDh9RUexBjvYZlsEe5Xy3YkG2J9WCj+jL\\r\\nUrBZOnonyDGl+9y4MUpBY3hr049y9C7X+xKkQA==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"M8O4M9CDRz4qU47NEy5sCcFb17xoz7ddzKBqIO70Jt\\/8Lik+utGwIHLO55Fx2J0jN3pS2ZjCP19Z\\r\\nyaI696oUYI4Ly3A6qugkKUb4VRXzx0CWu4d6OzuJni23sZ6Nm2AI1mjkLe+87DYmwhpZuhlgMW\\/n\\r\\nGtcfk5lQsSuV1\\/i92vwVeiMlgiU5n9iCX3AMpXDfZdhSxG10LeImbh8sHPl8Y1\\/Qrm+MepxnRf+s\\r\\nowfuAWKssRxF4fAp1cVPQKlpxRHOLLJI5dcwWw\\/KO\\/9oQfQz7JyPA1XoGF06dQD+37Jb1RJbWghM\\r\\nu21am0epmR3DMzqVqk97lcjGiaAxw2GbwWN1Uw==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(7,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"BMXPst4msGll1YZD8KSQeXe1T3r7iRd7q0l511FsN8CpHk4FIlyjNJSfFE5VgJly0I\\/AtYqUa3HH\\r\\nRli\\/Ay2TFQVVZjR3Aryh8ah1MOUIVgWMXkMCohVbbRojviLm+9oTUyQmrj0JzGTdzDDgIVRynolb\\r\\nt0MG\\/DNnaISQXAaKeLECNKvr7N20pT7mFqwP2v\\/0tHfocxp5VWbrW1w3y5ALZn8iux0tA9mnYAh9\\r\\nkBF1FwnWe+oV2MdJdlMKZH6PXyne3jNqP8EHAMSWzQu8LnhobWCh59TnzeoSUeMgyuGZuVOAzKOX\\r\\nADCuQzzKfIzNgDdqiXqkLD9xtj8Wgl3FWyx9gQ==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"KCpkBkgmoxXQMRfrsl6jGLqoYT8Rkld6EuNENHuWiCuHGhDDgHF+1mbuVt6ni0072ilUG0sJLx4n\\r\\n+Cw5UIpWk\\/FRLNKpbhMEiu4xY9xyl+32vMyHGJCHaJa\\/STgdVsuLL3ZCA0ArSb0\\/KIvbCAg6Sdvl\\r\\nGpBjejGaF0t0PVQ5PRSjao50txeBrz3dGX5\\/gMUZNEXdd\\/Um+SydgxBW+mTtXsI62wea8LIQk7eE\\r\\nJlMW7zsaElp141UMaWvNg4Ilxez5gqWLMrfJYO04bIL0LFAs8oDMtIGRysGMkw1qpcsUHgo3L0h4\\r\\nZSaWHZpC8RR+AewzxGwqW7fL8KYfHrHDGsraLQ==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(8,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"UFM\\/g0kxWUpRw7ddkuMZFy64l7OGj1If6AmHM7Xx\\/4Xps2okaN86HCw\\/QJB9JOHd0Gp9DLgvGU5x\\r\\nqrZcz8GqEakSdSxBiSdd+u2NGwFs\\/dNnvW3mE3jmbAMEL563FDDaiw0z1gPbcxaY\\/XzBCYoNAvWg\\r\\noyuteOA4p7KUg9XeADYuIsrvI0LkBMG078PllAqF\\/Of+ef+Qhb44b64Ej9voWxMdb\\/SIcPtBOlwu\\r\\n6iF+JZiCKU0tyy1kn2Qrk4TqorJjqAFbzC1aIFOylwdgFBfGYKtxGyoZqHSIXZzAFLLDs9pCIreO\\r\\ntO7ju6CmWVV248oK9WL3FszTUUXunpxtBM3hfw==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"TgSROh\\/uMXXJfCde4u3Kt7Nm\\/EyzzVORBf\\/xgrkC6JLZ\\/wAP5JZKq7JS+V4PRwBRPneiPH1f3DJh\\r\\nqasd08NlaZcEX9ffmMoYhzR0T0gJ3CKFeTwzfXq+Qy0nCbr3RBi7svqmPSHPwGG6jIOguWodmHJR\\r\\nOVcv25lFP5opqlyZ0WOT8IpSOfD+DPua1gTQ8f5o4p5TkuSPYzTnr89IpdUxtul5UBGzTiBjpQn+\\r\\nMf4XtllX4aLnGBAhD798a6\\/xQsVWKg5ujvQFhhWyNrt8Uv1ZWvUbQzmCfTa9y\\/2gNPy7DJhFQJw+\\r\\nqDxTrn9lQelu6zU8WirN0hrun5VAHO2rzGtAEg==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(9,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"P8EZCaZHQC4uLUAuTSUs17zfRGc2WWWwl3DKLoi9c2v1sVG9YB4tF0L07d1QbQvWHrI5BmuyrN3x\\r\\nrMIzOkWxE5nHoxDWR5gHK8FGjzd7O9K96m+eoDfAGUepkbuLmYILFoDYQRbwP6GWe5JRQ5RWggiR\\r\\npqH9ycEQm4vCoTkBv3Ee4C5brzBuq9mITBxmXv8In3fDxXJSgtuUzKgjpMnKWjOwe6plQQkfMrDu\\r\\nv2jmCx6jAbNq16v\\/cF0XIlKuHCk\\/HbM9ifs+nx\\/BLT7uO6ACV2Ammag1f0VuX7\\/EwCLTlPeouzKg\\r\\nKy+ahN5iABLxfICNm+Q0nKa3f+70lxyQZM\\/S6A==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"O5jCQ1+MShEeAkUUoJB1Q+ujnEJfJ6DFAFzAHF8RGbNhmH1DuirmtXYXsdm7blhToj1k01G9cTjE\\r\\nWsm\\/pbJnoF4LmAADnbeabWPyIu8gzxoGMZea7iCmRqBxxrhrJ8xeAxBWZgysBfKPNP2fyDqdYmh1\\r\\ntZd9333grK80WG\\/6Y6ZpTqX1ZCcoSuTqeEfYdb8XUbKLU7lQ0m6A1FhiYxhCoG9hEG5DAq4DESis\\r\\njlqC0G+\\/JicQcCNra\\/vCN7gQnba5tGpfdM62KJr9AOCMBG8rwukQhm1wZ+iGh0si3e4WIFHTh1uA\\r\\nbAAhcxtbwYY6R7cXVP+27RGqTQgRGZLqkcSYMw==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(10,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"HSC8PaG9lAuB84JgcxWpPTAE3HLsBlGj8K8SZY8XLV7yn290s5m+UZS5r1p1xYD7KJwFQ8x1bXIp\\r\\nPyn8skzy8tIWSPIEuWjhXIazYdRn\\/UushRdJZhFPV6tmQVrxFLJ04hiu9ZtZcZaDQypir300wmBJ\\r\\n8gRhK5cZMR+5KDrWmuORfV2B1HC\\/DujVXQah6jtgjEenug92et20zi\\/w1wQSM1FEbEOVpIAqBYcC\\r\\nXIQQd1GPL2X3B4bsZLB6VhL7AIZMlcrS5G+qF18LBtK4wG4gH\\/lxOP7zqofwkIZVr++ND5PXlO5s\\r\\n4fCDlyiNPLnf7aBmjcj4iIEdlQBVJmMNfdYIng==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"QjduO1ZUcwkZ0VH85ng14aE0JSca++DIxovFNWOy1\\/\\/uktBiKHrG5AMcinQ6UO2P6+IbNpmVs4cL\\r\\nMICVd04CvzNq6P\\/bGwU24+bJ\\/E1i6N+yqcHyk9\\/j4AsdIluKCV6\\/nZoEXV3Df1nsr3Q8lGI\\/5nPg\\r\\neq+JTcceC\\/LgKozUcPO4rdxCg0cyfQ3TlGHNlBWDlSsAYn8e+bp113\\/zJQsb0wgeldPkDZiuI\\/3F\\r\\nmK5hUFH+VZA4o6hTSAqfgz+F53252hCQHLbaP2A+yjudO3efziuoP+swIgMUfzfJ7ceokwNiY4oE\\r\\nGs7BCMgRTII9yW\\/TbtwA\\/zkiwgVDEDj3B4b8ww==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(11,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"C0SFo8eIdC5R2VF1Kcl9GJnRwlwEonojTKl2JDsLmbbqdeakCx8diIrt6FFSa15ciXfNyAxjlsDj\\r\\nLs4mwHKzwenebPlREeEeBMTj\\/9zIUjgp0BD080JXbj+iFE9e8z93Aih0RV1uVR7JyxeDt3CuZWNM\\r\\n3c4x1QtIf2hKPZuv68oZuWY0sBffB4uQWQYmoeV6Tqp9tJe8t19C7wxA3vcPDlib59TfBpX3nDk\\/\\r\\nKdmb5bwTzGTtb\\/NXyYIVy44tfyJ1vW3wYnnG0jPBphGLPFXOdl4lTak+PUfbOADLl8Y7nrUl4qiz\\r\\nSX\\/\\/wPT38I4JANksXV5VFf\\/x0AedoUhikQKweA==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"HKZgGJsuAS2UG4g2R2lsN+74N\\/8sCukbXd29FWg0tWXtXZUJZiksvROcca2vQk4erz7AfbPfHmfg\\r\\nZ2WDW8dOGIqsL77T7cgTbaozT9p4UsAi\\/UMQZ9f+qdX+DGQF39jQKENokWxGO147Qer2nUOV1HaM\\r\\nif\\/\\/5Yt3BR09U309COvgu9D\\/kf5AdDNrVFWi4j0mRKEW6HhzVroPSHzpheNtj+UUa2uIutXg8Dvv\\r\\ndXj9pQgyOacxgRF1\\/euAKV0f5eaSnz68X58NX0XL2B4DQj\\/\\/fl\\/nDGjjxRqMFCsL2RMRC9cRDKJF\\r\\nlwgI+hJIi4GQ783WszJFig6Am5RkJyBgHt6y\\/g==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(12,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"Gj3gM1t\\/vWGiyWSo46ixxWspyZbu\\/3eGu9vtJjJe\\/086cgsojF5hA6E02fiv+tKz3NQwNg4uZoJD\\r\\n\\/8RIfWmisiaWBlCpo0MmecUKVwEoAwAWL75GAp+yQNyojZTOchEJgAAXXVCt5+gnHeWbE+V4VI+H\\r\\nlHO8HZbnaAOSpjngO0cjcOehAYsmkUDtEhxx6r6mJvWxlEjL8v91Py8+j9YGxt+dwdEURZ+SLs7s\\r\\nBZ4Lpbai35hzbzumsPV5u94Kd3ya3uVsOwDjSyAeB\\/Uht9ApS75A28xwMJMx+adSu1vf+a3kxohI\\r\\n7fL8pEjU5rhbWUEgh0DB6vh6XYhQ4ebD5PXfDg==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"NbVtk9rV6Z2Oee7Sxjxl3Nm71mNt2HmTUGlwxSRTVg\\/Vps9FmbkOXYyAuIGvMeg992oHZaG+wD7V\\r\\nBQffL9XJstUIJAeDDzKP9vKxBSDdvb2gRd\\/tDSghz4cICp4o69MksOrZ8Sq3bQuesD8D3NXuy3Ok\\r\\nHduMSO8mMyHbrXY1e1gcTsI2NmaJy91srBn4G1ky+RfmoSjfGcwg8Ou65FMVX1yPZlHzUq2IqRvh\\r\\n\\/ybQaV5h0HxDLnEuRaNxC6QFOXrd8ZcNhL2LTqplVIXBQJxzaVnkiyiC\\/nIsE+RfIFHZmgEBheRs\\r\\nhj714PzAH9bxzin+i5QyaPsIL1Rc9iUfquK6jQ==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(13,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"KFfXgfWAk3+WqzOOXhxgqDyY618EeExhENin6AtzG6APrQQ\\/j+\\/dqnW\\/xQSZLHtSEGq+7xGFQ1Tb\\r\\nmU4jNGWAG4LwP1ZZ9I2USURY1z7\\/NXF3zGIogegQ0Ejq9KaBUNIpVQlkn16hlMwfVPlaSukO+7Dk\\r\\nDOUojb\\/unHzgpKTSDv1d5vw1rTZK\\/mI8wDpOOjlutAnxh6fJXUo8u8Lk9Md3\\/1vUAHo5G6+MijXQ\\r\\nx2cw6git2c7DYc36jT0LiaaavF3IVm6+byRYrljKwZJByQyOKqKYNYwXueCbTrn+Bn9g45QFfCTO\\r\\nGWaYCMbbmplB93z97gtoK1c0E59YXWN4gUxkPQ==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"UwyEKexIONWw6Lvep7Eo0BMZFKjjKQGpsjuBNoTcFplaBTI1N\\/qOjAvR4WoAsNYcHdvmiBl3YgTc\\r\\n\\/ohlQinx4DMb5ec8m8NWOwxl11WcwiAyyYevkS8R8A64JBWwB6VqenDIELdrgjAXWEFxVbTWFhPl\\r\\no6uQhRvn7is+6lD9RxhT7HjMJjIkRPLkS\\/bRZYKrT3aBN7pxFHPHYfq5YcaHscSEo4EnIVGTc7gC\\r\\nChvJ0vykneCMlflS0Esk7QpkxmJpnkHjMpomKDEmmovltgjLWN94qfQjACNJ3fdn3XKBrAHZHXUj\\r\\nOWcvzo+f\\/+0wFp08Op+\\/DKNirOsNEiqYB0FC3w==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(14,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"MlGrWme+pkxC22kGJmNigUWWXCeVH\\/HnbYBgHqyjsfWPjf+YbBIOCO+CppDS1Duea\\/SwVAZUdPAz\\r\\nvB3IHWhKg9BLtEkVhhGyue6pO7frhJ2byd1HcS7heg9c8i6sgbijMtWpKKQuCvHQaa1+esVhZkHP\\r\\nnmbhmxSJHpXF9J5QAVDZAlOAz6\\/t1ncsB6E634tyQgIZ6ungNl4Gd66YEqZL8XbPxkz8zOkMqUL0\\r\\nfCrhMUAg0Ds2dIF+p\\/\\/kFjHWaj66jrcnk\\/WzedyoYxiDoWvXVFQtrGmdTqCENUgTPRXxopKpXomw\\r\\nWSkfpDPhgf736g5kun9um3Jm7+YCXnPOiAv8XQ==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"USI62l82YSa2iwEiNf\\/OB8cxmuOXHb\\/WliPhFL0lIDXTkn5YytHXDHWxst2B777tVK2T+tdnK5bG\\r\\nv1RLap5OwQpYGjKHyzv7UU8WasoU\\/8I21uR4HTIOl3z89MB9GnTTfbryZyyr4BbaWXQNFN0if6k7\\r\\nbYU3vMhRuwb\\/JYmEg1XwiHg7\\/CYnSsBJiXFw3mYlZJlJH1WkMKTuxw8ljCweZh1ogrFffHF4I\\/JC\\r\\nd3EeQhmB7qHG\\/zJlKp1VYebG64PWVEsO3iVQrY67Xtrt7QMfvFlOfbsV3y\\/L5hlPz2iemb5aOQ4w\\r\\nExPPdemN9RCBBZyQvVskLgelghjTzupq\\/oXlLA==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(15,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"QX3zMX\\/FfL78JWn4BNFLy9f7eZS1c9eW3TrjQWiiMNC\\/PB+OIrd+VKm26neRiqKbG2ks49dr61gS\\r\\nHvN6x2YXyUH+O+Ktt\\/coxZ3f0HwYOWn9cO3ob\\/qMWxgtBHjEJ6cdlVLFjqawr7BtlwI\\/S1jtrRET\\r\\nmD3nJAf32gtUJijw8vTcOD40ZbTZd+czJ46QUgOIaz5g0IqkxQlHLxJ9vba9SoCYcqwpOMTfE2kk\\r\\njeraWroUIqcFKPkO\\/Ui5xpOOUMRAbe5fUaPEowet6ys8sr3IM1+EGUsQGGDJfQsnjUJZXsyf7\\/XW\\r\\ntxEeG1qmn7gO9UTvhL1UGA+Y6NLeXcybx0f+GQ==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"GyO9wuT9Y1gEUgBD4rsBxjrciMWDjc+j6jBE\\/cg0v9veHnYQtYw+NCOMMX\\/60\\/mtystSnz+k0VnD\\r\\nBD9xbuaUJBETFqLG\\/1TiE9lZ5zDu\\/jXFuzbVcX8v4BArwBz4O5li3T76fxLc5Rx8Z9FaYqJAUKJc\\r\\nNeB5NnWqjhDNV0YuD+eZdOjziyyTQSrRLhAghRd\\/hAVZOOlNnXAT0kgrVg0jz7QpeBVZ6hhaISr8\\r\\nsGlsC0doQHICNdj7fn1cmlK4Eld\\/1npQAR7gAOMdEpILvbUSAZQJp\\/KmhrCFqRi8XBYO1rUqKBwQ\\r\\nhoU6+ZMJJYJQQyaNsdfNix2nm02ng+GOGhJBdA==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(16,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"LNSLDP42Uk7qZ0FKHWCri+aDWJJVLBQDjT75P\\/GuwQDdMTFILngwQTEulHxzQZghlWDwYL50KE4j\\r\\nHL6fOfS5aUPqPyQ5BkoaFOJYV1QQEpTU6fENxrI31ROGnswxuplnimn94C2ZdeVfCkRsb3M9Jc8Q\\r\\n8EUFDyWaHrpmsZavQDxNEghUSsXKSfdzaoJiZqKREOzpUkf2jzyh4si2E+N5F45RfSf63gt7Lsga\\r\\nKftnpoWEqm\\/y9qGROZYk\\/HKm1UlXLahcrmUrWNQeGkgg0DxBr4KKUV+11blbHW+t381ljirQSf4S\\r\\nkG\\/7cMyZpUD67tt9pLz7enSvFppy0e+gsHdI+A==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"SQTzwT+RWWUequf0FXBY7u+gF62TGtqYr+HbutLS8FzS\\/h5KI68gdtQVlq57EoynNdo9y4R8ZZCy\\r\\nu4N1\\/m3cXnIGvNymn9InNkkox2E8J3Jnbp2fAtQvWPbQ2\\/29S3TxCPY0H0RlykZOKKOUqTEzf1CP\\r\\n4b0At1Vja2WRIqkP8SnZnN7u\\/w0pN6huKSyiAF\\/XqU\\/wGNg6ZLGs20URiLxTwLRZiRlIPRpPPGRD\\r\\na4t4ZWjzYdSUSgCY08b1XOOspP\\/n\\/jWap2TZexJXwQk6Vs6OEF9qHU9sDeR+20tNUJqnBWVBfkO1\\r\\np0F1Rj0fkQi1KzVOopBX7P8AzMHSGZ8scTF7zg==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(17,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"UNeFgXYTpZW8uf6X1RV5e\\/hnmukXkGYWGx90EkavHgnKCdBQmksNxkGcBee5z0DCkJasjByWvJiv\\r\\nh7+1h\\/nP59ufoLND\\/QR2xfps1GswxSTU80Gl1TFrbVGQmDnGF5TldmN1ugyZptfk9IQR+NS1Qt1x\\r\\noFkRs6UctBdf\\/2sZ566Tfs5qDcc7pO3lUa4d885vLUxLzsIPavKEAfUtpROPJ6318sZqj9\\/FURll\\r\\nJSSqcRr4+nRFYZGXt+3UE8YuI94fRa+JddmW\\/lvt6Lz\\/dKJ\\/piGGau44MjX9wg+fFzpnqUij1LBu\\r\\nVArdDBYip0APxuxzmpAxn4y0qSFznOsAR6bHmg==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"MrwjiFcUtoo+XI\\/v+L2x9eLkfaBzMnjLa4DuU36gyBt8gR\\/LFq4zKoK4URtGbzJuWLVYpGcjDyxS\\r\\nRqiRH62raoKtw1MVAzwyM4w2ULKv7l77\\/CpJBJ96DOToRwomohKj4SQg3mof9YIzkr2kQ1eMU6sQ\\r\\n60rBcjZrB8J2pYZekPEBNePD1JfMWjbEnaq9ZvMpYKwKzSzaV\\/8ZeNzH9mJ6oPvz71qrDMsPMuKN\\r\\nDzehqJBeU+QRkRtT2O6Cihk6v0f2MnC9EJkYJaOy9WUHHNrSd9YnCfeW2OXzFc7GtoD3EZsjjJit\\r\\nmSSTiZA0zCqhPFoZDxPJv\\/xPQTVB0fpAmaEfDg==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(18,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"UNe\\/QU7XPwFio381QMWMLIgF7VH9hYa+nDiqgdwy0i\\/VJKHY2O0ds2K0QfUAecf7NsMQhSq55zW5\\r\\nzaZzbKL9qzZ4NAtSwL47PdjGWueqGE5JevGdQ92XqIX5GtCYzU\\/oIZ1JMV+DKYALQiYgQ7akaoh6\\r\\niSQEx4SxyUHUsBAoNaWeR1OOym92gTXL\\/ZLEdcESKk6Ds9ZzG4EO2ETsaAGZ9Xdd6nj+KUpWsMCH\\r\\nw+h38J8nkJkuSYsKChrZ+TG4Fq3CcyT2RT5jc7NZGowewSO4s3G2oQmNzmCgNqak150SjeZPw7cG\\r\\nudKQEuKW6zz7VV3aOa5Lyft2lfc0jfDdsLwKNQ==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"GdpVtiuKbwXBfmq5Z9YHgO928le7U98klFyfPLKXmZs2Wlb7ZzsT8V6Q1ZyU4ZQTRfwZ6NxGZizS\\r\\n6CFte8jUdAV18tyh1fvD8s8kE8YvNoYF84bTAsFIUhvtxNGPvJLpBDkfoYaMz+3K7sNudkaFwQDV\\r\\nAlq7OZE+qSe6qvSlwd8fqvkhY\\/cxFgsZ6m\\/0o\\/CoCrcEnV0iFjoaCvxh9xF9sekdFCzN+gv1tAKe\\r\\n\\/OPy5IfQbhMeDTIcx6N6sjjpZ4wCn4zdtioiq\\/piT5XEWKHb9qC2kAY1WvcVLy9nQFTn3erR3a6H\\r\\ntHL4\\/WiP7QFZ6YmWQ4K1rzLGjuJkXFVU4\\/dZfA==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(19,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"PqeWvefRNlO9ykxvsWkNk1nlpKx+u9\\/K64P3PT85xjm3fTb1N8EklxKx14envpsLfXq01W2gniYm\\r\\n3lGe\\/q3Ag97hEatQWulvoIUbD\\/LPGlibj7Cu44OAvTEdGeKRKhF0pG4\\/MPqdPpTkAdL78mxKSi8y\\r\\niaeFzFp8\\/10UwrGX7Ps3Unz\\/kxx76Xfy4J5nmL+bdosOTlQMW\\/2uqsSgXjvCi0y2wkJRSH81xJKI\\r\\nX9Jy8pG50uuZ1MCz+jHfo++TK5GQSUV+cUVs+uxkQm4c+zEi0CRFmssX3tH\\/lDlzHa4c0lbnU\\/58\\r\\n+GIwzqVaLngteFOUbjuabhQVeu4XrztHd8s74w==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"NigDszGK4Gv7VV5SpFW4KyhbiUUIye5agj\\/qOWVPx2B21rawHLo2Ua\\/WVf0e9brx+xyHu33KM2BD\\r\\nIE3ktpehsrNGXmdiqr9v+GbDXVpHuSTO+r1wMMZRiq+n4LR\\/T5vT\\/D9gTyZYjC6WR8mamh73ClHz\\r\\njlZMv00kZiihWqHW\\/2hzEqjKUKKkHxFcFLNOVGuJSzM4ejhTcc0btK+fOGWZEidGILTxCFAd7Es9\\r\\nse9WEcd5p8vTwXLfwWFnYgGLxh1XgZ76lt4iJcXlBOo5\\/C7Na4kU9X4dPvFSZhzhHlBr9ODMQDtn\\r\\nOqVQY2EEpbIA8RRn76\\/REZ09uzxTyzKRUC7e9Q==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(20,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"AMRMOjN0Eo\\/RWWrqpsSVGK+PqbHZEimRW7+IYKBrHiRDhSwVj4myAxVVSvIFANkQ5QDdwtAlqVxu\\r\\n5BGq88SNE9lLAohUFLfmarjOkM+hgvNv5gcCDMJD0238\\/TS02zMxuU0FzfFmSR8emNIr85pRErUG\\r\\n23ohgbEnY842K\\/DE62YlHc1Ra1X5C0QN+m4sdxM4ZnPD\\/wgllBui5W0OUSWR131sQ3KVIGBKBD1a\\r\\noyPzM6LlM6lwlqJfuMdTl8aLJ\\/fMBEr3YcO9DQVZqwZzYomT5esxTgsZoa7rQFLHfDRa15yl7ITJ\\r\\nRVP7yhWvcnWeNSBDDicEgHXDrdb6O1VEhNJl+Q==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"NH3owq9AzA6t4OX8nkedGmsaCcngiXoWDQJ59tKKJhreZhrbunP+p0+TXX2r\\/CnWzlPWquPunpeJ\\r\\nfA7xslXKA9wKe+OEENN03WhnrJPWbuhsyZw3ZVbL7E5HBaVMrah\\/IuzezAMb28p3D86pKVicJYGP\\r\\nzf9K9OXHIg6y\\/alMwDX+1jO+yYQcFZ7xCfc3qn6BvoLg3RvFEKPjS\\/BmJL0baLK7fLstZDGlH2pt\\r\\ntb35mURG3vD2XNDCgvFzC1nma44Ee8vmFWwAkMN7ncUhSVM0XpVREfW4MPijdxJd5+ppQ\\/mPgdl9\\r\\nQhrjxoMX9\\/O7VNBlsMI+Ofv1ds727+y37oNTgA==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(21,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"RCudtyiph9e4AOTKCZ7WxU95HwIXxOcnUrG9N7Ith8HgRycWbsSINEZQucUl58fnTGqUYYK7edj5\\r\\nfA8n1BaIAOY532p4Tb23xTO9cgqykbZB1YFCUal71nxBe5NGfrdcpnXVKRbzXH1Bi19wlOpurNyf\\r\\nphq96aptXXWgBFGue0UWJrJNdiunAnkyJmJffWj2mConqblqREd7pmtyBXaqOr1GDxR7WWpzt4bx\\r\\nLtXNcVFE1L1KZRZQ70MOsB9af6NIv11RuI6W5DDNOqG1E3Eo8K8XLt2PoisRBxdSMCWh5eGGYFpp\\r\\n9z4uthigjkBrPak0CHoPY0UUbDjNKe\\/cNVIBuQ==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"H83BP\\/mLnXgJ4QW5cIm0dGAsqU3wUgipjw52nZTZXmvglZD8OriDnjRMhn1M7auuj7lo\\/7pS\\/NY7\\r\\n18lHd7Quu7268PCj3LnNBXVulGf\\/XjS4UVmeLGMRhhODcqrnkj0uMK1GfLteyISCzzpxLgFSt7sh\\r\\nKTwtitM73i+a5A5FwuU\\/5cqIB5nKF2yfid3bWowlyCzTazr+1VbH8h2hdSt5ZCI6CuMHZZi2ZCHn\\r\\n9qu70oHB\\/QpSkLQNak\\/YYmzf+b5t2OpHghwTV4BTJAviXNe1yalKeZdwbEHt2VyRgmUWxfgTB2vW\\r\\ne5TBkP25JiXIgTKJKihK2q\\/jIlbzuZyMJK6yGA==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(22,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"T\\/cDkywbprwYPwpulTNUMAMPUS0viC10vcOu4a9hZ1kLsYrJvIDpVxQWZ4jPeRg514pKHsbw\\/ef9\\r\\ncjiAdvqyJDBLcX1523vR\\/h3AyUGphQSIPaJnPypCgkYnuAfEHBc5Hk36CkcR3i9LTOo3X3UzwCEc\\r\\nZfJ62hyGemtZwN5yZkHUJbl8NUDTr4YyQQw+XMQzIiARu+\\/XTq7Ejy7nvIrmFYln7vjgCsHfB4\\/J\\r\\n70Gv6xQDQNywneXNRGabA5N2oc8gtRUOx7aX7TJovbyjybtsn52dfHbWHEtDoknhbPdZRQVSJ6ip\\r\\nR+EyYWemkPtwpOmm7vZ24volb3x6bxZo83DT8g==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"SMwdm8ODEcoQl3rQCYeMP2FPUXF4tSq42li5Ns0B+NCPH+qSYQvmM4R9j1Mek2R1bvynDgX+3o10\\r\\nioO6FZPZAP1SxCMnG\\/5zJpKwp4a+Jo6VIRev5USvbl6ccRu0yZKI00s6\\/SQ6kd98yrVijyqwdR8e\\r\\n8KcNWkDcnTr6VTpl0WlMWkd6HIzV5jKG8uqpCCPKtYtXja6MLaaNdUzh58J\\/RHVTd5Srxl+NDD9X\\r\\nXDJC8yl7ywUIJZi\\/toAxnOWOOLydke0798GxYT4RnmHdaymUk1Kma2V3mpyftBUNurToST\\/P2cIB\\r\\nFx2HZg+cYgeAfyVvUC9tEUH6H7S89yB5gdiZQQ==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(23,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"QbDeaZLFNKOznEc+ThoD1BiZYSdXU1LI405z\\/3IY\\/rtn20dCsjN4eJTtYCEsYHQEYkbklql+BZCY\\r\\n1rBA2KhnacGW63WWn8Wny2kgFPbGW2I3Spdbk8IFdZrZfn4lk9arZi2Qhonigrp2cNZsWRm5RNGN\\r\\n6s96kPteOCQD49KVCfpERZa4Jf2efU2ezyutZJTmX7vxKzbFevRFAFitYGJR0PnL7QsfvLpAhQ93\\r\\naH0ISm6Sj4nNXpY8qdlM1\\/BR8QAZmJWMS7i5vaAOJmDf1c8olSRLVsVpq9+Z\\/JoeEzAG8G8x8KzU\\r\\nTsk+KmGzypPXa1JcVuUWpRC28f1WREXXGMRh1g==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"BiSB67Fwdw4WSr2KrMKUTlJiI3jx5r+tvoIYpVy\\/dYh6dfG5Qvnnmibq2\\/3gCtZrP7Y1K1axPkYF\\r\\noUhZRz\\/k9EEG\\/zPzCIUf5diAOpU4IPMxNY+f\\/qZLUNZ7vpOYeUD0nIIqxZXGtvb1qnyRU3VKPjES\\r\\nzqfWBMVsIsUvZGSUjyOGf6hl875iZLVTdFAoG9p+le39m1sw5jNhycTUdqfHJLG1NAg1B+TxV6vJ\\r\\n\\/3ZfW6SM\\/2htFT+y2\\/5\\/Up1h2ibkmLWlSOzJLqHK7T51E8vPh\\/XPgcTAEFDV9Dlx4qGUBaRF+mBk\\r\\n3jMJhHq2vwoQd1lJGjzxXvAMzU120rgYUc4Enw==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(24,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"HELL8lx\\/c2MhP4qNC3Mtdof\\/l7H9ebuTcfztbYmqOeala+Zr6BTvgfU\\/aQ40EJQI4iVjh94lMrCn\\r\\n7T8QlosSC5j4e9khrGJyf1JwOy9n9io2H83f0TJho8SyZCTvHsu6d6JDeVew9Xqh1jcpnMvo17Nj\\r\\n6mjugXtTUl323D8gYAl5Cx7E0yUEjJ9WLwo58kt2Lia\\/ZL5Zxa52GgOXD2Xn0GId0WdS26qy3cND\\r\\nN\\/30u\\/3uXOJrMxo\\/B9HqxOHIc1kyIbp97Kz7k2rt\\/7Nf+TCu8mwjLULnpqRmjgPD3J+lm0ZK3Xva\\r\\nh02fm4UJUni4mQhGRFjxXk8mytyCoIUdbW4pCA==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"IrpHdaXwjxJpMDkX7v2yEZnORyJcsIQNblq4fcUm4G+UGG2edJRKKyI3Pt0tgt3zAhAOK4BcScPe\\r\\nT\\/vBL94XTnpQxi8\\/MTOkuL8MPHLy2U5h5B7OpD\\/RPj6v6gxQssZperYITDN2X7APUUDshtAsq5XY\\r\\n4n4xrmd0WgMjZyvVWXaoQVQc12Tqf9yAG4IiSJhyljxNXx36XOUAwQBn64nb99y3Rb\\/7rhRdXVTj\\r\\n3ts3SWkwU1qH1husDznl1gZqyS7t4gXeVUqeVaazID92x5AjlTlZEOy8lxgVE07AlKBAewOuWC5x\\r\\n657Ot\\/t+JxF1yTeezPb8rUPG1ryWq3rRudm+BQ==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(28,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"HYqjgmGVgh5DQk09C26omEczSk0SvWu1frAJJabUxzVzYSVM1a3BbS371\\/\\/6fDIjU3sEVguUdvul\\r\\n+owxW5VgvhxdjyibYloW+hrQNcIBUefvJVPkDGSMXIZfmx6ax\\/n5JtolHHKaT0PZoGG5bSfWZ\\/\\/8\\r\\nC9GtI49HgHSng8l0DoaKVl9XEJ7L6qBGC7f1Yn7nupFU06FKRPO\\/CnUjtsp8bBiIWIq1\\/XsxZ4A4\\r\\nKJdWVSKpS+BHw49w1O24oQougpTxP2fEqE7GmWm1XpFz4kG+BOhcR0K5VA+ByPYAKK+UAcX4HJVT\\r\\ndAZUY2JwyjYjeuylPe3I2472CTBq2O4O7ciZXQ==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"GstTRmTxt+4pYlkirZBUME0iSF4dKKO8sVdv\\/7oWtvA91YIFluqzowSt1AFaG43derszSuj3q1gH\\r\\nkVefKDYwbkt8W3\\/pie6luwrLrK3pKTcj5nVg3PnRZKMRkVSdoqHpfMqFO4P2oCfYCQ9xCm2lkQPf\\r\\nqJ2LsnjoTiu9CWZUGywlPxvfM51xqh9qCuz4ErUwu84UO943Rw9128xsB\\/6CyKtK7fRyiDoLKBBi\\r\\ns9em5ufCpCZ75oOF\\/DtZluUrRW\\/tylsqqJm4KPq1UcDfkIsCdz\\/NzkMXBpDucplWGwBhGZ\\/sv\\/DI\\r\\nskw5aRhqm02juGcQ1McpFU02tvEB8hFNxJsaYQ==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(29,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"T2\\/qqTQd6cO8r9mStwjs25huxz81ctZWfOIcaW\\/rgPD+fSzDVTYUUh0uPxteFV4+i7CFPJ9Liavj\\r\\n\\/k\\/ah1zeSbcL4pOcTRnEfA1jyfxAbRDLSkH8zN6ynLOoF+X+d4AeDEqdK2ei0fgPLQeMqXzAxwMJ\\r\\n9VKh6u1LOAoFfofImO4kMast8mFguAJ3LKYX5c8U481wI8dVxUa5pyvKnw4K8dQqNNY+svnqR22r\\r\\nJaJ+McBHbdyWZq7Rk0cpPp+CQs1Z\\/ADoyKppmikrouaNhhDUthiPEfiEWT5pSwz8zxVFx52J+2VW\\r\\nMoyy7hT6k6uAT\\/gK+EdEISDZ26WDG6sBdHbUXw==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"S5A3DenBkR\\/ilLO3z7ivMUq5Ed1Io8fAUQ+i1ynahTAfdstxbLND1JJhK6leJrlInxwf0Lc2AlPC\\r\\n9Go3IDAT0vg7rIIpBQZrCrwYppKOCV4YenILcnSp83Y6+xKqcVlwCu4yhmVPeswzM8fw\\/feM74Y9\\r\\nq2FwR\\/Iiv\\/Bbtr\\/05IjivF3K55KGpUoclCG+3xVRsrc7jWp6YPSFKQDily\\/dGQyFsUaE79yBJivo\\r\\nwb8rmhX42v6qLxS3LRV9op7FFyCVCDEikhT+iuPafsgKAZBODPX4fhJ4ReCOphjpK8uqJt5x1oVs\\r\\nG9f67URBYjWvB380xfIf\\/J4i8ibywFlyVZrJtg==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(30,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"UR3NPBe65F0Lz49W9vL6bO2870oxiQnTFwi8Fr40rCNSAsP2jvm2rS+S1ILu38z4u+sOqSLLBP0t\\r\\n8COG7ILHhmVmw7ZFMNuHLmjCXEN+7I2xzmMe5NhaxqPYpmhwBgK0DocIbRmgWNcbsSjqhp886iOn\\r\\n4L\\/e59XibdGq8AvHi6JdgwBZb2Na8G6MlcbY6q8vdjqm99RtJCbS4TMJU+C8U0Fa8uYsiiHofoZp\\r\\n5eBQT9rDkmoLsBhjaFWvF12ZiEsy92CczWxqtOonvttBM438lKjhpPlLgoQggGqIAzJxghztyetE\\r\\nBxDabArCpixBnhbLsaNatr44j9flD9cbzi9VJg==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"NhDNVToQzScgw\\/DN+wxdfYZwQwfPi2cWOvl4KGMI3mUueNbPtee2RIEOWsKQcZndXAsc8Madzldc\\r\\nGHcWMgkMHGHdyOeMv8zVqeXGoQOSnpz9iYmiZJxFddlK3g2ChHcpn8vKhjKoubIJ2Vh0ThqHL0uG\\r\\nsLxStQ96Fg\\/g18eWwmoFj6HrbX+iJ+IWqMvz0iAs1RXgpDpcLut9A5GtwxgI9SBKoaZiEpyQfeEr\\r\\nVXl09dGf0OkmpYbgNo33O+THpYtVIBg9xm1cddIimqRPXCvAeG6PUUrN7H6anUMSrppKieiyxuDv\\r\\nZ9VhK5xORvdwMbk4wI55kDxX91FqCgyFIxG6QQ==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(31,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"NkZlJbCbvA5QqAs3z3h4WaEsV7Cwj2Nk2NiSBhsf0koQQoXe25wO8ET2\\/oo4ku88v5CjB+0ugSfp\\r\\n\\/2MYxcleg8QrDz12mZD1HATSwzTH4sJmg9dzaagmJsoDYz5QVtY4QnhsEz2rBwY1hsYl\\/rD9PM2c\\r\\nVbhyiczF17674UmfeE01g0kLsDfNoMdoX\\/kL+UUH2zPM2bdsIO26LwWNLSnUCbKgJAaXkCmchuc5\\r\\nsCmKjFmIkAH\\/kLVM1KleA9C9MFBVU3sItZzSl\\/hJjbPne3lWO14a8yphy\\/E60JIo54Hq895H2Yip\\r\\n+6IjLPIaS1PlzLrF4TGVYil0vEhmz3D\\/M2da+A==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"KvCo9wN51GICybpQZFad1H++g4Vi\\/w89CGjJyh7fLTSWsNpKdu1oz6qIuhNyw0NPRtA3ozPiFqhs\\r\\n6nV07D3q3TCGmq62JzcMHIRFdtA1SuZ8BqdbytsOBm2V0MkU29JyLRUCldnDuUHp1KOP86xyG+RD\\r\\nbd2lC2nFVGASrct9fe8cQynkzwxL2ouWCTHzAsIAp+lrhoavSYTDQeLBNabWwpRqfoU26pnHdAQm\\r\\nYlZRXWrQir91oX36So9+l7vpqRSEKz506YVxMgAlrBjqXfIsZPp4as02fcUoQxJEM6R5smd4SQNy\\r\\nuwBDg6grXKyXyqfVtyGX5lgDNcsJTMo+Rr0+gQ==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(32,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"Pp0kImQTaYcqdSGWMr5syi0Nqbn6yCeogndudRWQsWNsLcG+O3fLtu4e7tKgkTXpEdi+WvOTQ99M\\r\\nMP9ESC8X04wXkBLrWK4jp9lO0K7yxZ0QtRIksyzMaTNlvRZdzEUBfQVVy+AaNnaB54spMkjLHc0T\\r\\n8M4MbkcIV+40BUWD\\/RNzF9TG19z8hpWs46\\/enIKSPj0fzB1bKCZPiTo4bJM4da\\/t9GEhPTVaftbb\\r\\nfF+OgAUsaN4WKVMqdkAe750pCk7AOeTb+aAf85EjV0vJPiwDpugtpqW4tkYBbTQbvKFMG5oRjlKI\\r\\nbijqNjmBlqiMDQvuxNcZcQDNlVtlD+HHPtBCzA==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"UJ\\/xEukqSIWuoeyLWrkJMb2c5CQXVo7G9J5NmLd5FuaIkPtSkQIKhSmNh+b8xCQPefTCd22TDkZ2\\r\\ngVBidost2FPnEMPLNq+RkDxwufRj8KfOsvUhpTAkKCiR9RTUeLF1u13atDMU+p7eDUS88BwgGxTu\\r\\nriPvG8GxBBq7cZQzuhqykpJbfb\\/fyBBroQ4cWGJL8ivGusixx6BAUbpkge+ys+BffhHHPQsS7Ynl\\r\\neWuAEuCs1NGK\\/FyPmQyOHUhb1p56mkYDArOkaWcYxnWzOaCE5A0xd7eH2kpeIeLo7dvzXsfRvld1\\r\\nbk5ORZr\\/xs6X+5kZDgrQRfa7bzzjaSUQJXWW9g==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(33,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"SVugXMWXjJMaHHeTVGsDXwMXW\\/Mu7ERB81uhUezXEU\\/nQgP42T1o\\/tCY7zEx9O0cUPvm\\/KWXMo1M\\r\\nyFlo1ASKibfZGAAUzUttaBntCZl8s8acb5Djf57aeLbeEAB5KTDbvIbKvLAahJ7u\\/p\\/QhZqVcRav\\r\\nJLWgR+Vsf1aHGYaFUO7BZMhwblQViyK3EHfiB7XUtxQSF5kgEBCKomGQA5N22FO5Bu1VDVj3nR0r\\r\\nbcW487XdkCon\\/5Jc3U\\/DatxdLzNaDVqVblLUNc8tcZfDDk8qQwgzcFI4sOX7VGcF9Vzk39O0bF+4\\r\\nDLcF5Cz3QUOo+laQXV9qNjVe6H0Y9F35tZa\\/VA==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"OLfZPU9SWXlLA5rzKFrGNTgJZhDmMANCTipQJMaj2xz9l0hCG11mILE8RbsIbKztndn4kzwZA6dg\\r\\n24RlqbfAwCiKpA01xHEMNJTXsgIfjkNlGC280cMQpmyLWiLAO8HoUTZNOUd+ujkdxzhrUKRftZB3\\r\\nyfdb1zNvc\\/j4z+gJ8sNz\\/gGvzxufFlfUZsEHBbw+oZAUi2abThkHgBvr0+ma\\/aGBkioiqeQ5RQKO\\r\\nXsx2bhBcCSpY8Ohm4+gmQlsVtMLuRFBeqYFjds12nU7QRVcNZLmCec57HNFK0kLzYIVKFSERIz\\/w\\r\\nDXKtS+bNRrMKkoqsMXdazFwBWFQaQai2p0EPYw==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(35,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"BGNxK2hrIcvloWLAprF43Y1k8cBD2qKvssUhhowIRFoCB46THEYh+MQ8kvtWjk+Q9iv8pQyyadgs\\r\\n28ZrL1Xa4bzYBBnPFzu3AH3Ou+T+YD5yNUAl65eiUMvGKAc7EeOxUE2pj59uplAu6BDUwpkIVJy8\\r\\n0affqkwWk0OQgfN6qRLTDuA+Al1NkJjAt9kn5\\/gLCQ1bFXieOKK0UIYkMMLZzGi3uQxswJWSDXDe\\r\\nuKdRg4cZx8n+cKkmLlg\\/2nODkttHyoVK4JjQD5o2T32EnPflTtmEhQh4HCBuMtpZAtUEAk4sNbqA\\r\\nKszB\\/ubxQAsKEsEGnV3BoDh+0y9622yU11w2yg==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"VLj\\/1Bh5i1o5WyDFnU0aQ4l\\/KigNGh8AAhWRhbIo7\\/rQMGlf9LRymiCE8+JYgERmslwZRWlq\\/kZv\\r\\nBlO72ZyDLBwpXT5s\\/4V\\/MgnbwkDZ+6fuvb8h9AS7c89ZzEmiQLuA+nm1BPDdRR+gzbwsK9ZDWp1M\\r\\nF9ztGgpSU7fAX1B+M4yByZR5oVRWJVETT6XElwGpz2Fl+OnRUH16\\/DOgKsbleG+IwOOkzCPsnqLQ\\r\\nPjK2hemqffY0uT49i1I6lloZri8hSIx4XzE4MEwlhB1sR5wrSISPGZWLeOhiK0r75K5bnAtYkVzt\\r\\nHp5Acy9K5ssZkXdQOlhXGrbb4f6yfrpjb5k4jQ==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(36,47,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','chicken','{\"author\":\"db.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"IGSgGhXfBmbi75QODkpK8anRa9rZfDF2RyagsOI5aFxbgEBRZ+2nnQrJD0vgn5jzoO9fgekZrapF\\r\\nqTRb5q3C1NYA3owjldLvdgCgktWEfahyyPNLWTRpU8G6wpuehV+qTNDZttEqGPyvx0Us+Rg1+a\\/3\\r\\nZgQsqSuHiGS7UBT8nnAztpxYeEmbzCuCj8JJ2ywTNLLuMLnqUT2pYkM6ro2lO+K1pJzYluM2s3fW\\r\\nJdrWEKuRLTh3MqOI8FBOLAI6ovpz7O3PxzQKDsHHY9ewPcJGRZ\\/IhGcrwSwhTgRC3PH2GyEmXQ68\\r\\nt2KC8wGBYrBSaa1rJgvSC9XHzZWweibu8O9+XQ==\\r\\n\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"Hoh73ToaZfd0v3Y1PbxCQyO2MtW15CiRIAC7qmvQz9XFX3\\/w3eimMyYDmSqOykg2NKk6Y0KJsr0B\\r\\ndMV\\/NfJ4R11x\\/Cmu7umyfcUy\\/EXwLiHDN0N6NSIkS4mMz1Mowpv3mIBrPiyT6TGm3C8MVxXx5kxb\\r\\nYLUua\\/Sg7KAEnP5faJK53Dp2tMyVDukZcpM0SHq2tZFsQGkvrRHncyBlN8FQpBCcy2dUXy0OQ+z1\\r\\nVKF8ssSUT+GDcSPGCYinXx9q6xFbhOnfwx\\/F5zC2qbJnJ3WXIk0xYq3c6pAZ8ib+FEDXAR03oBqE\\r\\n3Q6F1trmJOM6rqmI1N+q\\/P92peedssW9gGfweA==\\r\\n\",\"show\":\"off\"}]}','',9000,0,0,'on',1732245481,1732245481),(50,52,'ACCOUNT','tai-khoan-lien-minh-huyen-thoai','chicken','{\"author\":\"db.NET\",\"name_product\":\"T\\u00e0i Kho\\u1ea3n Li\\u00ean Minh Huy\\u1ec1n Tho\\u1ea1i\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"RHrWVrWZGglE8+P0\\/H6Apf9G7Aj3Kph7rGi6\\/JzRatGsvle59JzZhR47TSDR1C0ODe1yHPD6II51\\r\\nNv7\\/qaRRzR9fIG5Z7d8VzgtkbOGgmgaPujAgbDkEoWjjqGmAMVoWkEGPO2n4C5u8o\\/zd9ITSe2Sh\\r\\ntzrdStBFrxmPCwUFayWA6Ih+dO4u5mW5hqp6ntBfSpLaETyWz40WVALyvSSxP4KhlKaWJ8edBoPk\\r\\n5GwNodYdpNmKMuyCgJGBFTJb0WcvVrhm15lBQjOy+kbk1QphDyB4bMsx+uupTvElWtR9SIaLUvXY\\r\\n0lWobSX+PPkZr7o0UxHmDPe7zKOFaRoCTesV9A==\\r\\n\",\"show\":\"off\",\"taikhoan\":\"R2HDJlWG7jowQKm3EY2W+C\\/5wSECp80W6odtYu9QiNJZrD9KkfYmb2KLE2sOaex1D67qfwl83Bq2\\r\\n0XOYnEEHc6S16znZXS9spO27T7ZB08rtwbI6Om1WUlwwEz1\\/sbxqSRo3GzQh7k\\/yF7CiZyKGYdWE\\r\\n3Q7IekHpAx9hxFkXo8Nm61SfVd+6ZwVEtrHNjOkh8EB3LaOJIh4Zz\\/e40NMvd146j2Nsb\\/bR9FzR\\r\\nnfqnmyCBIIXF5sp3Haro3ovr10Fty2Xgu2MRp9N+sGXBIsuIVPLq9Y2lZogAGNegeZK2mZJcZuZm\\r\\nTQR1Byy2nPWlrol2R3kcGZuT9i\\/5cN9E42PfLQ==\\r\\n\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"Q+EHuHqGhGKwlKenFgYagEW2nTcVvdD9BOG4f8AqMsOZOUdqo018HWo2yureQZWymYQaDv5fI3C3\\r\\nOxVp7IvWO29+kuAB5ouZEdlxrjaSvi7tfkHy58NlZKFWoOos+zySjbV+QyAWCKaQ7I5AxLk2TSUk\\r\\nkm3VCcPwZqiTIlTX6BPbsZIZMINN2huetrL9tlU82SzMkCfEkwh7gP0q8iFwRP5KooGsN0X+AYui\\r\\nbC5QjHH61gOTqMH5+oDYmLOYJIuf3T0R\\/cQxiKIRzforuymF+X3P\\/mardFwbvlNtcmJcmJhsMaeo\\r\\n6RhKQcxFGuR5zJGtIwQEqQ8U+VymoZyk+8hPow==\\r\\n\",\"show\":\"off\",\"matkhau\":\"OxgD\\/JAbjr1GsQE9zMNM8yjb338ZZgNKEKrVxmCn6ME1UwXzTvve95SGAGmSUqPxocYmLfQcleI6\\r\\nEaUovEI5oacvFCmzVLBjsYbmtIffE8nuWeF63eM4psDNlmn62cf+WCw5xOFbtQdwnYg41gPhL9KJ\\r\\nhdSyk6M2oa\\/kQ\\/wGpGpSaQGBIkhuoeCEPr8Vu\\/fxDc2qtq01ZRDV1zABJs5MfNvqU3C2vs4gRQ\\/B\\r\\n4Qa+2uPE6Fkmf0\\/JDW8IQwpKSzF5wG5TCp+bh1py6+8gCkfyevy+ME3XYGSZh\\/TFPfqQatFrNrtp\\r\\n9w6BvbiANoe3nojZRGZpdIaUDkxerHZ+F9xmmg==\\r\\n\"},{\"id\":2,\"label\":\"Rank\",\"type\":\"select\",\"name\":\"rank\",\"value\":\"ILAwFqWmyqzSfm4Y0o+gi\\/J9pe1w5G45Jfs2ZTz5pn4Knmv+gllJg50SzoEcCSNhIMMowIGpwTuL\\r\\nnT\\/H7W50BW+9hLLBmK0ISbcv\\/\\/fZU0YnROdu82E+A04cr5fFcuiG6GXzJmQQ3wlutK\\/0XuGQqLc9\\r\\n1uo5F91SElCzYSL\\/5hHAW2CZJe+DDCERddVRUMIAqoo3rY4OwlWUJctXhM8vzk6u+et7Hem5NTsO\\r\\nsLi\\/F+zJN38koX5colY3WIDld7EWfcSO8ZfTGyYMm+cN1b\\/8UZFrP5SpbwCoJSDdupqn+adjVUBg\\r\\n2Xu6oncKwCJyuvdPJWB73F6+Xk5\\/9Ft5+NeHYA==\\r\\n\",\"show\":\"on\",\"rank\":\"S\\u1eaft\"},{\"id\":3,\"label\":\"T\\u01b0\\u1edbng\",\"type\":\"select\",\"name\":\"tuong\",\"value\":\"UnuGiplOSzAIETx9cy0m\\/s9pPkhTqB9MjgvNhC6ON6VFvZGVIQ8wYEhst2mVZNRiq6lF4mXHCuog\\r\\npIqdGlbX0nJbTDndU3lv9qSdEv3NXsreG0O7NVTVjnXJmbYwNwU9NPtDp2i\\/\\/J4k1T1PC0gSCFeD\\r\\n8XkL50l7eFdtmKLGsfueR93WYgueOyUVsUZAnp1iYX2\\/aOVe6O++GlgzaCCKtyX6xqX1fpSTkAiy\\r\\naPV5WwWeOXCa06jGKv8wW\\/dXHcPv6nJeoAuTxzt8aYkoRlVmsR+\\/i2dPFm58GEwsSiaRFC++kgnZ\\r\\nqZu\\/YkTWzRCt7S2KtGjerxaDPbPQ6zITqTse5g==\\r\\n\",\"show\":\"on\",\"tuong\":\"Annie\"},{\"id\":4,\"label\":\"Trang ph\\u1ee5c\",\"type\":\"select\",\"name\":\"trangphuc\",\"value\":\"EKaLJ7tpzT7Mw7AgO1bxztgezj0\\/0W5oVSuknKLAHc080IPKjV6YiFU19A6CJnIql\\/CMRoeM7hTA\\r\\nSZ4+v8IL9WK2z74Yh4OvRO\\/ruDGE\\/Jp4cklvlz0t2Zl3qfVSENM5geysTWXCtVSVGqomvMOTuG9y\\r\\nh3Xldw84dGBIKdu3ZYIb\\/se0L6Brd+u\\/CczR\\/qsVfqiF6mlsLLQMn30UGhaAzTlKffhox9NcsZjZ\\r\\nWH6fpd9EVPlVmURAQxp6KL\\/DO0uz1DEOcCG5sA1Y2AcAJis5yQKnN+\\/UWcyuvKuWqIEJLYiu3teQ\\r\\nBGHg+RhnhPUMykf1gfLYJvs24ffBIXrwjbB9Yg==\\r\\n\",\"show\":\"on\",\"trangphuc\":\"Annie G\\u00f4-t\\u00edch\"},{\"id\":5,\"label\":\"Linh th\\u00fa\",\"type\":\"select\",\"name\":\"linhthu\",\"value\":\"HOhmP39swts6m0GpWcfGzSWIbil0FEsQW9wCTkB4jH0Nj6abP7LQ8HdVPFGB7B1c63MRuXYGgAlk\\r\\nd8fnSHJYq7pBC445a8GPdqF8+Fy4AC7XfZ4OHVOGqnywu84QwFNza6cH6+tSWFyFr1DPY3sTKNcb\\r\\n4yAkCKSujAX4J0o86vr24ALqsz+qquFzlR8ve04ZG9uCz33yw1A+2bYcpf+HmAGrLnxQOoge3xRp\\r\\nS5xKfe5HDiHnvXmsmLWULFD66y25hAIc1fWPn47mQdtjP\\/lDKuMedYbdz8tH1HA7YYZUMQf+Islf\\r\\nDXbLS+YtNYT2mUVZH8GNdivzgEdXAXGl+6zEXg==\\r\\n\",\"show\":\"on\",\"linhthu\":\"Th\\u1ee7y Th\\u1ea7n\"}]}','[\"upload/product/0a97c882d1225302ccb91add27df5a40.png\",\"upload/product/4924ec48379b25650a2b257980311e10.jpg\",\"upload/product/7cafa23b38ff836f2221b62464ac7a06.jpg\"]',100000,20,0,'off',1738733542,1738764371),(51,58,'ACCOUNT','huhuuu','cuccut123','{\"author\":\"db.NET\",\"name_product\":\"huhuuu\",\"data\":[{\"id\":0,\"label\":\"huhuuu\",\"type\":\"input\",\"name\":\"huhuuu\",\"value\":\"U7g1N6xCpVsY895EpF\\/Kjq3b0ps6fgGMuoSZP5DMGE3DR80Dg6YfsZLb0u6FMAd1Du4sZpue5KVa\\r\\nibYyr3CZgXDrTe3HDoid3QbI3HQ4KqFOv0ilJhOJPvfBXvOlJ0TKyDnB8U3IfJMNzmWn7BOVTI2L\\r\\nA12nZojW57A+ENBXiB6nrV6eYRGeXUfyEZJD9rYPeZtIgfHA34pt0rOTuxQDD7bQVmtFTjHbIx8a\\r\\n+8DqYDKrJP8bjhM\\/r7xASNcDheXmgDyVvnepFzmafZq+XVfxq9vfDSgTfbGwqx3idldEtcE6l+lz\\r\\nUN4XatJMG4+jkNJdrdx8IaWzmDvMu84cLAv5XA==\\r\\n\",\"show\":\"on\",\"huhuuu\":\"ddhdhd\"}]}','[\"upload/product/06d0fa2b19dd4bc4f2e9b2864540d95e.jpg\",\"upload/product/c8a647e2051ccaf43cbc7203d63287f4.jpg\",\"upload/product/034db31e5723c5d530cf919fb7402477.jpg\"]',500000,0,0,'on',1767949612,1767949612);
/*!40000 ALTER TABLE `accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bank`
--

DROP TABLE IF EXISTS `bank`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bank` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `short_name` text NOT NULL,
  `accountNumber` text NOT NULL,
  `accountName` text NOT NULL,
  `url_api` text DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bank`
--

LOCK TABLES `bank` WRITE;
/*!40000 ALTER TABLE `bank` DISABLE KEYS */;
/*!40000 ALTER TABLE `bank` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banner`
--

DROP TABLE IF EXISTS `banner`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `banner` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `stt` int(11) DEFAULT 1,
  `image` text DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banner`
--

LOCK TABLES `banner` WRITE;
/*!40000 ALTER TABLE `banner` DISABLE KEYS */;
INSERT INTO `banner` (`id`, `stt`, `image`, `status`) VALUES (1,1,'/upload/banner/bannerA8TC.png',1),(3,3,'/upload/banner/banner7HDB.png',1),(4,2,'/upload/banner/bannerGOTJ.png',1);
/*!40000 ALTER TABLE `banner` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blogs`
--

DROP TABLE IF EXISTS `blogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` text DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `display` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `view` int(11) NOT NULL DEFAULT 0,
  `footer` int(11) NOT NULL DEFAULT 0,
  `create_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blogs`
--

LOCK TABLES `blogs` WRITE;
/*!40000 ALTER TABLE `blogs` DISABLE KEYS */;
/*!40000 ALTER TABLE `blogs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `boostings`
--

DROP TABLE IF EXISTS `boostings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `boostings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `stt` int(11) DEFAULT 1,
  `name` text DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `boostings`
--

LOCK TABLES `boostings` WRITE;
/*!40000 ALTER TABLE `boostings` DISABLE KEYS */;
INSERT INTO `boostings` (`id`, `stt`, `name`, `status`) VALUES (2,1,'Cày thuê game',1);
/*!40000 ALTER TABLE `boostings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cards`
--

DROP TABLE IF EXISTS `cards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cards` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `trans_id` varchar(255) DEFAULT NULL,
  `telco` varchar(255) DEFAULT NULL,
  `amount` int(11) NOT NULL DEFAULT 0,
  `price` int(11) NOT NULL DEFAULT 0,
  `serial` text DEFAULT NULL,
  `pin` text DEFAULT NULL,
  `status` varchar(55) NOT NULL DEFAULT 'pending',
  `create_date` datetime NOT NULL,
  `update_date` datetime NOT NULL,
  `reason` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `trans_id` (`trans_id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cards`
--

LOCK TABLES `cards` WRITE;
/*!40000 ALTER TABLE `cards` DISABLE KEYS */;
INSERT INTO `cards` (`id`, `user_id`, `trans_id`, `telco`, `amount`, `price`, `serial`, `pin`, `status`, `create_date`, `update_date`, `reason`) VALUES (8,4558,'OBCELU1716475892','VIETTEL',20000,0,'10010392430741','116386274388131','pending','2024-05-23 21:51:34','2024-05-23 21:51:34',''),(9,4558,'OHLGFQ1716475913','VIETTEL',20000,0,'10010392430741','116386274388112','pending','2024-05-23 21:51:56','2024-05-23 21:51:56',''),(10,4558,'BRGTKQ1716476804','VIETTEL',20000,0,'10010392430741','116386274388145','pending','2024-05-23 22:06:46','2024-05-23 22:06:46',''),(11,4557,'NFWRXZ1717133246','VIETTEL',10000,0,'20000276928201','621014698716530','pending','2024-05-31 12:27:30','2024-05-31 12:27:30',''),(12,9,'RNYFJK1767949174','VIETTEL',20000,0,'20002156571714','557155761651562','error','2026-01-09 15:59:35','2026-01-09 16:00:00','Thẻ cào không hợp lệ hoặc đã được sử dụng');
/*!40000 ALTER TABLE `cards` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `stt` int(11) DEFAULT 1,
  `name` text DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` (`id`, `stt`, `name`, `slug`, `content`, `status`) VALUES (1,0,'TÀI KHOẢN LIÊN QUÂN TÙY CHỌN','tai-khoan-lien-quan-tuy-chon','VuG7m2kgaMOgbmcgbmfDoG4gdMOgaSBraG/huqNuIExpw6puIFF1w6JuIG5nb24sIGdpw6EgY+G6oyBo4bujcCBsw70gLSBMw6Agc+G7sSBs4buxYSBjaOG7jW4gcGjDuSBo4bujcCBjaG8gYuG6oW4=',1),(2,4,'FREE FIRE','free-fire','',1),(5,3,'GIẢM GIÁ TÀI KHOẢN ROBLOX CUỐI NĂM','giam-gia-tai-khoan-roblox-cuoi-nam','',1),(7,1,'Tài Khoản Liên Minh Tuỳ Chọn','tai-khoan-lien-minh-tuy-chon','VuG7m2kgaMOgbmcgbmfDoG4gdMOgaSBraG/huqNuIExNSFQgbmdvbiwgZ2nDoSBj4bqjIGjhu6NwIGzDvSAtIEzDoCBz4buxIGzhu7FhIGNo4buNbiBwaMO5IGjhu6NwIGNobyBi4bqhbi4=',1);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `category_items`
--

DROP TABLE IF EXISTS `category_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `category_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text DEFAULT NULL,
  `unit` text DEFAULT NULL,
  `factor` float DEFAULT 0,
  `min_value` int(11) DEFAULT 0,
  `max_value` int(11) DEFAULT 0,
  `status` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category_items`
--

LOCK TABLES `category_items` WRITE;
/*!40000 ALTER TABLE `category_items` DISABLE KEYS */;
INSERT INTO `category_items` (`id`, `name`, `unit`, `factor`, `min_value`, `max_value`, `status`) VALUES (1,'Roblox','Robux',0.002,10000,500000,1),(2,'Ngọc rồng online','Thỏi vàng',10,20000,1000000,1),(4,'Liên quân','Quân huy',0.001,10000,500000,1);
/*!40000 ALTER TABLE `category_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `favorites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `acc_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favorites`
--

LOCK TABLES `favorites` WRITE;
/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
INSERT INTO `favorites` (`id`, `user_id`, `acc_id`, `created_at`) VALUES (19,9,51,'2026-01-09 16:07:31');
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `flash_sale_products`
--

DROP TABLE IF EXISTS `flash_sale_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `flash_sale_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `flash_sale_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `discount_price` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `flash_sale_products`
--

LOCK TABLES `flash_sale_products` WRITE;
/*!40000 ALTER TABLE `flash_sale_products` DISABLE KEYS */;
INSERT INTO `flash_sale_products` (`id`, `flash_sale_id`, `product_id`, `discount_price`, `created_at`) VALUES (29,11,50,20000,'2025-02-05 20:06:40');
/*!40000 ALTER TABLE `flash_sale_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `flash_sales`
--

DROP TABLE IF EXISTS `flash_sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `flash_sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text DEFAULT NULL,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `flash_sales`
--

LOCK TABLES `flash_sales` WRITE;
/*!40000 ALTER TABLE `flash_sales` DISABLE KEYS */;
INSERT INTO `flash_sales` (`id`, `name`, `start_time`, `end_time`) VALUES (11,'fdsfds','2025-02-05 20:00:00','2025-02-05 20:20:00');
/*!40000 ALTER TABLE `flash_sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `history_buy`
--

DROP TABLE IF EXISTS `history_buy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `history_buy` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_acc` int(11) NOT NULL,
  `type_category` text DEFAULT NULL,
  `username` text DEFAULT NULL,
  `username_post` text DEFAULT NULL,
  `detail` longtext DEFAULT NULL,
  `cash` int(11) NOT NULL DEFAULT 0,
  `cost` int(11) NOT NULL DEFAULT 0,
  `created_at` text DEFAULT NULL,
  `updated_at` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `history_buy`
--

LOCK TABLES `history_buy` WRITE;
/*!40000 ALTER TABLE `history_buy` DISABLE KEYS */;
INSERT INTO `history_buy` (`id`, `id_acc`, `type_category`, `username`, `username_post`, `detail`, `cash`, `cost`, `created_at`, `updated_at`) VALUES (5,44,'ramdom-acc-toc-v4-100-co-mochi-v2','chicken','chicken','{\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"RXgoKrDeX6lKFFrtYqK0SdirR9cKPI+qOohaA05g7cBGsuDPJ\\/UZPgMMwB00f8YJGLIL2M3OsRY8\\r\\n+9eLEbfC5s+4Lxa58RgSHjTatp+gT8I1sv4B30VyfAKL+pRomN9Yt46ETxPYysTpaxVevj3ceqdK\\r\\ntTfvVuV\\/B0LsPhyXPy\\/Z2L5yeM9WEX8VDQkrs2haNZlPFemdKjzmGk8+BOVUqdLZJ1Qif0rVsqoW\\r\\nux4LsF\\/rXc7jcYc6Gpe0EJ3x80kS1SJEVC67xTnlCMgU56gpCFp5ZO+kVjnTjeymngMVGtNGyiYo\\r\\nrERIpw5el3omaI\\/6BWohQS9HNDJ3OYojYDNviQ==\\r\\n\",\"show\":\"off\",\"taikhoan\":\"RXgoKrDeX6lKFFrtYqK0SdirR9cKPI+qOohaA05g7cBGsuDPJ\\/UZPgMMwB00f8YJGLIL2M3OsRY8\\r\\n+9eLEbfC5s+4Lxa58RgSHjTatp+gT8I1sv4B30VyfAKL+pRomN9Yt46ETxPYysTpaxVevj3ceqdK\\r\\ntTfvVuV\\/B0LsPhyXPy\\/Z2L5yeM9WEX8VDQkrs2haNZlPFemdKjzmGk8+BOVUqdLZJ1Qif0rVsqoW\\r\\nux4LsF\\/rXc7jcYc6Gpe0EJ3x80kS1SJEVC67xTnlCMgU56gpCFp5ZO+kVjnTjeymngMVGtNGyiYo\\r\\nrERIpw5el3omaI\\/6BWohQS9HNDJ3OYojYDNviQ==\\r\\n\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"AVd9oTm99nFDEVcfeI1nvbCL+h67vKBHDoxqsYFXf21LnOyz54FdtMSeghtf3kfKuYU1rapxO8dX\\r\\nagwTzz1VIVa0Rh8vswllqJIcTlpVTN2d37N8M3+XFq3oD2MbNLKz+gGdZlmMBI5jI9FjFRg7ccOP\\r\\n6eXUtGjwBr5zBscWrAnQfFwqL9F4gFdj49r4WGNG8GxAJbxCaUcttYjjAX6SnkNgfGYG3yAm5PSF\\r\\nP9lXZ6w3Frix3nbvJ3OBJ5YXup9RDgw2Dgi3BQ4Udu5hl4GwXGR81acWYaUDzg4pFe5okAIrWlDz\\r\\nXt3I0eq2iinf6zk\\/Mm\\/rhay6w7H4wAGT5HOviQ==\\r\\n\",\"show\":\"off\",\"matkhau\":\"AVd9oTm99nFDEVcfeI1nvbCL+h67vKBHDoxqsYFXf21LnOyz54FdtMSeghtf3kfKuYU1rapxO8dX\\r\\nagwTzz1VIVa0Rh8vswllqJIcTlpVTN2d37N8M3+XFq3oD2MbNLKz+gGdZlmMBI5jI9FjFRg7ccOP\\r\\n6eXUtGjwBr5zBscWrAnQfFwqL9F4gFdj49r4WGNG8GxAJbxCaUcttYjjAX6SnkNgfGYG3yAm5PSF\\r\\nP9lXZ6w3Frix3nbvJ3OBJ5YXup9RDgw2Dgi3BQ4Udu5hl4GwXGR81acWYaUDzg4pFe5okAIrWlDz\\r\\nXt3I0eq2iinf6zk\\/Mm\\/rhay6w7H4wAGT5HOviQ==\\r\\n\"}]}',9000,9000,'1736601654','1736601654'),(6,43,'ramdom-acc-toc-v4-100-co-mochi-v2','chicken','chicken','{\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"ChAJWmPm3AT1XhDyxuWLCmqls8N6EFLuWRSSSoC7RlleCATJ+Q7sw90EompeEMud0Nox1aAUkeV\\/\\r\\ni76iepX0ALTIq83RYlxs0ZwOD9BTyfRPqeRj2yESBpyaIaxtL4zW7ECzwTp1ZfjfTlqdZAJVW15e\\r\\nNrY8xxmFRUoxLpVd8u6GI42HdgIdUhb4pp1CgR8mlEpSEAdjAVftD9Ak64pCZwPHh699nn5JBfw5\\r\\nGAWjYk+jHmRcSmq\\/1ed0nfQNtC8OfjNJI80jbsdLGMBvtfjGjKgniZxNVEkHicSoEFuSBqVzSlsa\\r\\n503p6eoIvQwGlCB5l5es\\/FRWvAzhH+DMkIIRGw==\\r\\n\",\"show\":\"off\",\"taikhoan\":\"ChAJWmPm3AT1XhDyxuWLCmqls8N6EFLuWRSSSoC7RlleCATJ+Q7sw90EompeEMud0Nox1aAUkeV\\/\\r\\ni76iepX0ALTIq83RYlxs0ZwOD9BTyfRPqeRj2yESBpyaIaxtL4zW7ECzwTp1ZfjfTlqdZAJVW15e\\r\\nNrY8xxmFRUoxLpVd8u6GI42HdgIdUhb4pp1CgR8mlEpSEAdjAVftD9Ak64pCZwPHh699nn5JBfw5\\r\\nGAWjYk+jHmRcSmq\\/1ed0nfQNtC8OfjNJI80jbsdLGMBvtfjGjKgniZxNVEkHicSoEFuSBqVzSlsa\\r\\n503p6eoIvQwGlCB5l5es\\/FRWvAzhH+DMkIIRGw==\\r\\n\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"IRgGJ5RV0mL5ScKKBQUmcrtWBR53DRw22JrzTN9o60s9POCfO6cd1kFWpCyHVe5HXMRpQ1SlBTaG\\r\\nZqU60d+zF7eWLktbjK7vKV6SCHNZLJDTBlF9PPBPA4JqBpWjjgfwSSsHywRq3h4fBtZ20zcn4xZi\\r\\nheG20nCpY9hWKiCicD0VvPKQu1GnNxRkY4Na9x2KzOr48am0tsbwq9T0FD5UA3xge3ChJ5D\\/31+\\/\\r\\nBPAKWsHGavWxH9DCxQjgyCFf9qWx8kRpzLlkHvHMLz2pvMh\\/uDrZzTgv1mqphL\\/NBQ2Z3ydpc7If\\r\\ny3Ske4AX\\/EG1tw8IjgC8WECmyhyroqvKIRyrJg==\\r\\n\",\"show\":\"off\",\"matkhau\":\"IRgGJ5RV0mL5ScKKBQUmcrtWBR53DRw22JrzTN9o60s9POCfO6cd1kFWpCyHVe5HXMRpQ1SlBTaG\\r\\nZqU60d+zF7eWLktbjK7vKV6SCHNZLJDTBlF9PPBPA4JqBpWjjgfwSSsHywRq3h4fBtZ20zcn4xZi\\r\\nheG20nCpY9hWKiCicD0VvPKQu1GnNxRkY4Na9x2KzOr48am0tsbwq9T0FD5UA3xge3ChJ5D\\/31+\\/\\r\\nBPAKWsHGavWxH9DCxQjgyCFf9qWx8kRpzLlkHvHMLz2pvMh\\/uDrZzTgv1mqphL\\/NBQ2Z3ydpc7If\\r\\ny3Ske4AX\\/EG1tw8IjgC8WECmyhyroqvKIRyrJg==\\r\\n\"}]}',9000,9000,'1736601735','1736601735'),(7,42,'ramdom-acc-toc-v4-100-co-mochi-v2','chicken','chicken','{\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"DQ8DRwXLlhJwAnIfNpCUxBaEXPKmVqvsTqo8FyIPXBSxhUW708pDU6dgrXO+0yIKi92vUNT3ND6E\\r\\nxo3r2MjGmnQneHIDqhOEAQWoZCWAtO0YjrKOt08Oc1RJ0FutxvYrgJhiih9l09U36\\/xoVtlWqA+8\\r\\nIqjzpUdkMQSXm0hzEmDLz6VTGJ4rsFoBZAoBJH31CIoDSXdQhkre7kesK6KWGKg54+6+YgK0MZZA\\r\\nv1BZljrZE+JoEHaxhHbC\\/jvKiljOC1SNyHAGIO2Q02K0QeZ95hwMrSH7gUvp1BEZnF\\/KApvMedYU\\r\\nUqsV+8UmcjQogsbXf4I78C4XBtXrNVYOlAcn+Q==\\r\\n\",\"show\":\"off\",\"taikhoan\":\"DQ8DRwXLlhJwAnIfNpCUxBaEXPKmVqvsTqo8FyIPXBSxhUW708pDU6dgrXO+0yIKi92vUNT3ND6E\\r\\nxo3r2MjGmnQneHIDqhOEAQWoZCWAtO0YjrKOt08Oc1RJ0FutxvYrgJhiih9l09U36\\/xoVtlWqA+8\\r\\nIqjzpUdkMQSXm0hzEmDLz6VTGJ4rsFoBZAoBJH31CIoDSXdQhkre7kesK6KWGKg54+6+YgK0MZZA\\r\\nv1BZljrZE+JoEHaxhHbC\\/jvKiljOC1SNyHAGIO2Q02K0QeZ95hwMrSH7gUvp1BEZnF\\/KApvMedYU\\r\\nUqsV+8UmcjQogsbXf4I78C4XBtXrNVYOlAcn+Q==\\r\\n\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"EFE8eQCfDb7VQmw+oVvM\\/e839unCvY06N1uan75ihzXAd8Q7DZUnOXZ0neX6iU6odVjJ7AD\\/rsyj\\r\\nbRGBQ0m\\/uWWTEBWij8qNyIqlWZpMcJGNtV2n5e+DAnMfg2AK\\/Euy9pcNTwVM8ZlKSJvlujS9XFe4\\r\\nylukxNnxo9v4tB0E3RyagdXaSAotWywk1JXFLZoJ4yihhepnVgfaT7\\/SsbfjbhCuGBJZ4OS4SIVj\\r\\nRC6TxBp\\/e6\\/mMuV2p3vD1B8ZEjwyBKTFWEamLOF1EIOK057jWVMLQ7rsQ29+kf68IMpTy01xCOOP\\r\\n15envznJo761aM4omstGQBJI4JHiT0fNGxSAfA==\\r\\n\",\"show\":\"off\",\"matkhau\":\"EFE8eQCfDb7VQmw+oVvM\\/e839unCvY06N1uan75ihzXAd8Q7DZUnOXZ0neX6iU6odVjJ7AD\\/rsyj\\r\\nbRGBQ0m\\/uWWTEBWij8qNyIqlWZpMcJGNtV2n5e+DAnMfg2AK\\/Euy9pcNTwVM8ZlKSJvlujS9XFe4\\r\\nylukxNnxo9v4tB0E3RyagdXaSAotWywk1JXFLZoJ4yihhepnVgfaT7\\/SsbfjbhCuGBJZ4OS4SIVj\\r\\nRC6TxBp\\/e6\\/mMuV2p3vD1B8ZEjwyBKTFWEamLOF1EIOK057jWVMLQ7rsQ29+kf68IMpTy01xCOOP\\r\\n15envznJo761aM4omstGQBJI4JHiT0fNGxSAfA==\\r\\n\"}]}',9000,9000,'1736602678','1736602678'),(8,37,'ramdom-acc-toc-v4-100-co-mochi-v2','chicken','chicken','{\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"B0qkugepAMyCXWDP3p2a6Qggz1KOmjXjQSKgHsLAZtWHivjHwtsq1DiVG2PyoqlAKWPbT9aBF3+K\\r\\n6LmiFKvSCqPFyvaI2HHSeTu7s8wJiVQh3SzZ9fITMPcOpOBEoIVyej6IpXIWE1gslqc3vXYC4l6n\\r\\nkO431NrsBSdH1dFf25VduaxAgLHV5KXT4x+vG2JEq+QWc0skG4fAj4NZXKTgQwQMvvA8mMkkUeNN\\r\\nS+T1ljXQv3dfmhySILpXAPOh\\/UiH0mpSFyHPW+SZ1s2mgHBsXdi7FC925sOnxfm6uUyNvW07CdIf\\r\\nFnpWOXD3fD8c8MdCz0QmlAkKbdJSzMvrpngy6g==\\r\\n\",\"show\":\"off\",\"taikhoan\":\"B0qkugepAMyCXWDP3p2a6Qggz1KOmjXjQSKgHsLAZtWHivjHwtsq1DiVG2PyoqlAKWPbT9aBF3+K\\r\\n6LmiFKvSCqPFyvaI2HHSeTu7s8wJiVQh3SzZ9fITMPcOpOBEoIVyej6IpXIWE1gslqc3vXYC4l6n\\r\\nkO431NrsBSdH1dFf25VduaxAgLHV5KXT4x+vG2JEq+QWc0skG4fAj4NZXKTgQwQMvvA8mMkkUeNN\\r\\nS+T1ljXQv3dfmhySILpXAPOh\\/UiH0mpSFyHPW+SZ1s2mgHBsXdi7FC925sOnxfm6uUyNvW07CdIf\\r\\nFnpWOXD3fD8c8MdCz0QmlAkKbdJSzMvrpngy6g==\\r\\n\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"DkMczrHE5MsHEBYWSlvQZNZ3wa2l0jHGKBYbVyfjO81NtYqNREblXVyzbyELVlU\\/o7sCOkx4eqMR\\r\\n3Fx8YZwiVAnwxe3JG+IbpFr6QuFkywJbczvuLmBBClDsIA6EHcuQlvPkJOBMwlRXuz7io\\/KQJ7Q+\\r\\n4\\/zcDn9zXacMyzejNTdOQPRiRIA9yRGn+XCg9R4tqnoNjzFS7QoMepUCWovkGSJJcUVQs89AjxDP\\r\\nFW1Vq6h8cWFl8VMOdWQjYEXC3Fil0B7MIw2aZDhr7qSj8c1wPQ0+xrTjy3vtmdHkdFfKUYSqGxQa\\r\\n1QBHyrydpo2qlv3QwCGacyUiqlvtI8n2sJ06Ig==\\r\\n\",\"show\":\"off\",\"matkhau\":\"DkMczrHE5MsHEBYWSlvQZNZ3wa2l0jHGKBYbVyfjO81NtYqNREblXVyzbyELVlU\\/o7sCOkx4eqMR\\r\\n3Fx8YZwiVAnwxe3JG+IbpFr6QuFkywJbczvuLmBBClDsIA6EHcuQlvPkJOBMwlRXuz7io\\/KQJ7Q+\\r\\n4\\/zcDn9zXacMyzejNTdOQPRiRIA9yRGn+XCg9R4tqnoNjzFS7QoMepUCWovkGSJJcUVQs89AjxDP\\r\\nFW1Vq6h8cWFl8VMOdWQjYEXC3Fil0B7MIw2aZDhr7qSj8c1wPQ0+xrTjy3vtmdHkdFfKUYSqGxQa\\r\\n1QBHyrydpo2qlv3QwCGacyUiqlvtI8n2sJ06Ig==\\r\\n\"}]}',9000,9000,'1736602788','1736602788'),(9,34,'ramdom-acc-toc-v4-100-co-mochi-v2','chicken','chicken','{\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"Jy4kj51dKD\\/hD19ZDQTWh0BTUsb4Y5FzSF6aWs9UaGv63J5W6vllg3C1Nrr4ZQRWMUKSWdY+ly3q\\r\\ndr52sjedUxwH79NJX0js+8BS+HzAF6Q95TwLjJts5vw8hWzQTkJXqhy0O6dCbgr3PKu\\/zLSn5eK5\\r\\nvXRaFBExlCzREjlXOwkEexWCNUftc05MJO32E8Y7Q5\\/2pyOGusjwxv4xCcqIxSrh+1JoANohhGUY\\r\\nsQBWcaVcNsducSuo6aZKwB\\/YreEcqqEbaVPDg7PPn1TY8PXS5aWBU4sx+L2yMALZy3h2Fr+XHkf4\\r\\nh4o5Y2J\\/S\\/+smw5m+jkG4EE4ZuOx8Vycs87xsA==\\r\\n\",\"show\":\"off\",\"taikhoan\":\"Jy4kj51dKD\\/hD19ZDQTWh0BTUsb4Y5FzSF6aWs9UaGv63J5W6vllg3C1Nrr4ZQRWMUKSWdY+ly3q\\r\\ndr52sjedUxwH79NJX0js+8BS+HzAF6Q95TwLjJts5vw8hWzQTkJXqhy0O6dCbgr3PKu\\/zLSn5eK5\\r\\nvXRaFBExlCzREjlXOwkEexWCNUftc05MJO32E8Y7Q5\\/2pyOGusjwxv4xCcqIxSrh+1JoANohhGUY\\r\\nsQBWcaVcNsducSuo6aZKwB\\/YreEcqqEbaVPDg7PPn1TY8PXS5aWBU4sx+L2yMALZy3h2Fr+XHkf4\\r\\nh4o5Y2J\\/S\\/+smw5m+jkG4EE4ZuOx8Vycs87xsA==\\r\\n\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"CkRjUyO6xTyGFfa\\/4PKJDUVJHvAU4RFEC3LOEhdm3DkezwsRa9M15Vk7yI1YEc4eKLQk179uV\\/aX\\r\\nb0p9zEGyBJJjtTEVDD1lLRe9JOHmdMjqb6VzzhhN7pkN2\\/h3SCzEshzCQ30FKd7EzCmZNrZEtlES\\r\\n4WxP4mpsBsk5pcxkDL2WDzUmMSgoACA5KxrxYZN33wnvFo4f1HIMTMp8wXBzY0KI\\/BDzenxC39sm\\r\\nX+jvNFcaqdglI7alNauBSj1du67UhLHtqUe0rodebYXivLISfkKY4TBq8XlLWZtPTjM0D3cmT90D\\r\\nXj+SsOUTGXl91lCCjDnV\\/R2SkGpDvEac9VF8KA==\\r\\n\",\"show\":\"off\",\"matkhau\":\"CkRjUyO6xTyGFfa\\/4PKJDUVJHvAU4RFEC3LOEhdm3DkezwsRa9M15Vk7yI1YEc4eKLQk179uV\\/aX\\r\\nb0p9zEGyBJJjtTEVDD1lLRe9JOHmdMjqb6VzzhhN7pkN2\\/h3SCzEshzCQ30FKd7EzCmZNrZEtlES\\r\\n4WxP4mpsBsk5pcxkDL2WDzUmMSgoACA5KxrxYZN33wnvFo4f1HIMTMp8wXBzY0KI\\/BDzenxC39sm\\r\\nX+jvNFcaqdglI7alNauBSj1du67UhLHtqUe0rodebYXivLISfkKY4TBq8XlLWZtPTjM0D3cmT90D\\r\\nXj+SsOUTGXl91lCCjDnV\\/R2SkGpDvEac9VF8KA==\\r\\n\"}]}',9000,9000,'1736602818','1736602818'),(10,46,'ramdom-acc-toc-v4-100-co-mochi-v2','chicken','chicken','{\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"PvUJzN+45yAXRhgIW\\/7m38CvSyNKxk0hn04vvgIcInShcvfLzu5FFG7UaVjiOPCNqe770KDcpxgj\\r\\n0rNKqK0W0L2xjCAK+7Cua7T1LtQgC3ahx2Ptq72XST0yalERSf\\/CVTlBK5DtIzqVrRDufi38qPe9\\r\\n9zReu6gf7hLZoKCYUeN+sfdtUdIWMaUjk2B57G2+RVxW4nG9SgOlkGU+kkL+bogu+buwa\\/RAluJ3\\r\\nJ7oGY8Rny\\/ZfJRB8SVcpl6+yD1\\/ZOhE2AuBYcxZDklyN2Nr3nPN6Sy\\/fIH2F3Wr+EPk468HGARmb\\r\\n4oDut8Q\\/4CD5FCE3mzVMGjbf0bLbTqOfrM7XrQ==\\r\\n\",\"show\":\"off\",\"taikhoan\":\"PvUJzN+45yAXRhgIW\\/7m38CvSyNKxk0hn04vvgIcInShcvfLzu5FFG7UaVjiOPCNqe770KDcpxgj\\r\\n0rNKqK0W0L2xjCAK+7Cua7T1LtQgC3ahx2Ptq72XST0yalERSf\\/CVTlBK5DtIzqVrRDufi38qPe9\\r\\n9zReu6gf7hLZoKCYUeN+sfdtUdIWMaUjk2B57G2+RVxW4nG9SgOlkGU+kkL+bogu+buwa\\/RAluJ3\\r\\nJ7oGY8Rny\\/ZfJRB8SVcpl6+yD1\\/ZOhE2AuBYcxZDklyN2Nr3nPN6Sy\\/fIH2F3Wr+EPk468HGARmb\\r\\n4oDut8Q\\/4CD5FCE3mzVMGjbf0bLbTqOfrM7XrQ==\\r\\n\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"J2NoxqMKVXxJ0pzSrVN5HjqUqD06PbgoZsrAuSEV\\/+R8PboIUdM80jjlkNlvfplUWn2NzosU6tm6\\r\\nKtW6VmIKrw5kj3uFZafUMgVIFHofU601dKuANVWWIuJ0P4KQav44OCgjtlyQqofHpvjQHUUpHHtR\\r\\nPFraoZafRRObkjfT4YSUENuJa0Qh+SDga8l1Zkr51v2xYEThzPMr8aHnSWqkU7to32SuNX8UfDq9\\r\\nP7tkCitbf382dvUHPFDxmCoA6jts9Iyknim6j6xFOG6S\\/dAp4fGs1pFvdut4dtRHJwKCGDPPKQBU\\r\\nAkmCjpM1Z1yFVXIEH0aa8\\/6H\\/iC89v+JqBQxbQ==\\r\\n\",\"show\":\"off\",\"matkhau\":\"J2NoxqMKVXxJ0pzSrVN5HjqUqD06PbgoZsrAuSEV\\/+R8PboIUdM80jjlkNlvfplUWn2NzosU6tm6\\r\\nKtW6VmIKrw5kj3uFZafUMgVIFHofU601dKuANVWWIuJ0P4KQav44OCgjtlyQqofHpvjQHUUpHHtR\\r\\nPFraoZafRRObkjfT4YSUENuJa0Qh+SDga8l1Zkr51v2xYEThzPMr8aHnSWqkU7to32SuNX8UfDq9\\r\\nP7tkCitbf382dvUHPFDxmCoA6jts9Iyknim6j6xFOG6S\\/dAp4fGs1pFvdut4dtRHJwKCGDPPKQBU\\r\\nAkmCjpM1Z1yFVXIEH0aa8\\/6H\\/iC89v+JqBQxbQ==\\r\\n\"}]}',9000,9000,'1736603016','1736603016'),(11,41,'ramdom-acc-toc-v4-100-co-mochi-v2','chicken','chicken','{\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"PnDoEt0i3Ao98V5vTSgmf3\\/EG9nOe1CLq6EWx6tSwxl5oROI1sTjB0kQxzWzyhHL9ym6ufqAY0Zh\\r\\nHMWqYxxeg2LrhV6hGXY2DNBVjZ6lJ8\\/HgbuU8Ooua1BMP1EjTEzzF3RNJzHuSeUsObAny+ad2rnH\\r\\nUmK\\/rZLzSCn76fLy9mEx5Rxl2UzLLu1E2V0ketYbeekJmncsWa4TF5SU\\/cv4W03lBG+ZJf656YUE\\r\\nJp3bsPMwN8uU9tSdeasO+VLoGhZ4cMtvgs3uxHRTH26ZyrYwuPDBnurAFRFgGO69T0DBMBxFLA0Q\\r\\nUh6gYqaRBPhCVbXnqKLDVtlYPhd5a5uhLEjtbw==\\r\\n\",\"show\":\"off\",\"taikhoan\":\"PnDoEt0i3Ao98V5vTSgmf3\\/EG9nOe1CLq6EWx6tSwxl5oROI1sTjB0kQxzWzyhHL9ym6ufqAY0Zh\\r\\nHMWqYxxeg2LrhV6hGXY2DNBVjZ6lJ8\\/HgbuU8Ooua1BMP1EjTEzzF3RNJzHuSeUsObAny+ad2rnH\\r\\nUmK\\/rZLzSCn76fLy9mEx5Rxl2UzLLu1E2V0ketYbeekJmncsWa4TF5SU\\/cv4W03lBG+ZJf656YUE\\r\\nJp3bsPMwN8uU9tSdeasO+VLoGhZ4cMtvgs3uxHRTH26ZyrYwuPDBnurAFRFgGO69T0DBMBxFLA0Q\\r\\nUh6gYqaRBPhCVbXnqKLDVtlYPhd5a5uhLEjtbw==\\r\\n\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"Qkdst4trKffk56fjhX9LYrp0hEUeIQoLUTrzWyQN\\/oW0i\\/9XyydILCP6Arem7mKqGzfy+3V7zM+S\\r\\nc68oi\\/on3m+2MAqkYMnRNESiLVPS5KF8MOvI69Fu0yAARV0eVcGur82JDKXzkVoR4e0JFqmlhDLa\\r\\nz1iLPPzkD6ZTW+DJCI1EazSZNnT2bXsLRbwwCRxPK1A5nQDheHBiv2uN0FtUM33yZwXa4nudDxvr\\r\\nzFjehpZSZ2oZ7DGmGxm6PX5erDaiiZAl\\/2XVSbYPIZRAI7DOZ9GMEfDfHsjCTCx7sOnw38hlpC5L\\r\\neEKMoykk+3at\\/0ma8CgQxYBmZN9CLIa8yGTVvQ==\\r\\n\",\"show\":\"off\",\"matkhau\":\"Qkdst4trKffk56fjhX9LYrp0hEUeIQoLUTrzWyQN\\/oW0i\\/9XyydILCP6Arem7mKqGzfy+3V7zM+S\\r\\nc68oi\\/on3m+2MAqkYMnRNESiLVPS5KF8MOvI69Fu0yAARV0eVcGur82JDKXzkVoR4e0JFqmlhDLa\\r\\nz1iLPPzkD6ZTW+DJCI1EazSZNnT2bXsLRbwwCRxPK1A5nQDheHBiv2uN0FtUM33yZwXa4nudDxvr\\r\\nzFjehpZSZ2oZ7DGmGxm6PX5erDaiiZAl\\/2XVSbYPIZRAI7DOZ9GMEfDfHsjCTCx7sOnw38hlpC5L\\r\\neEKMoykk+3at\\/0ma8CgQxYBmZN9CLIa8yGTVvQ==\\r\\n\"}]}',9000,9000,'1736603062','1736603062'),(12,40,'ramdom-acc-toc-v4-100-co-mochi-v2','chicken','chicken','{\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"GDMezQGM0AZVF+PPc\\/fL4f3CT2rEtAkGcxSEuUb4C7eoDgjqdGD8sJkYAIEK3lulhuyxxpEvaiH4\\r\\n4PzmOgO4kgTsU7VW8c2QG3RGymAqGEzgVm3AxLpAPHsP29aIoyoqhxqEp8DCDtUxxGRiS6dMmiDv\\r\\njUUyd5RxhyImujWd1EmuU+1CEqqgb2a\\/ucDo\\/8XKEQTIV7Q\\/55LqVlvL+yoNQd96Qu\\/EGOvxiFr5\\r\\nSAuKvu6PSRB\\/kmqctp\\/Ao4zaJ\\/hMuzpjiekiXPeY22hFseUY5yJWP4FxFjB5vY+v0nABZmh\\/051W\\r\\n2nnyT6HXCDiVYIDa+ve8pXFfiEdF6hZfXrXGWA==\\r\\n\",\"show\":\"off\",\"taikhoan\":\"GDMezQGM0AZVF+PPc\\/fL4f3CT2rEtAkGcxSEuUb4C7eoDgjqdGD8sJkYAIEK3lulhuyxxpEvaiH4\\r\\n4PzmOgO4kgTsU7VW8c2QG3RGymAqGEzgVm3AxLpAPHsP29aIoyoqhxqEp8DCDtUxxGRiS6dMmiDv\\r\\njUUyd5RxhyImujWd1EmuU+1CEqqgb2a\\/ucDo\\/8XKEQTIV7Q\\/55LqVlvL+yoNQd96Qu\\/EGOvxiFr5\\r\\nSAuKvu6PSRB\\/kmqctp\\/Ao4zaJ\\/hMuzpjiekiXPeY22hFseUY5yJWP4FxFjB5vY+v0nABZmh\\/051W\\r\\n2nnyT6HXCDiVYIDa+ve8pXFfiEdF6hZfXrXGWA==\\r\\n\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"UJKqhWNZz7bTc7xv\\/n6Q+u90LYy0LNCPDNOtW0BSlrrh8CM\\/HX82RSDe5QL3IG0dEk0+YDoFjssX\\r\\nIQVfoBMjDRHTvKR65q5NBIP8MrAttMVQ1apao0PW8992Ta68hJbsOD3np4YQeF\\/6fjIo0hJUXga8\\r\\n7AcgVW2mQq2z8uYtK0zotdI1d2Me9HaSpLPNBVMMCzZdzD7mxoridpvhyel8oN\\/L\\/\\/8Nj8Ck3Fg0\\r\\nZAuKjCzDNsGtqoo0NTW\\/YpL\\/hHpzY5toGD+En+LRi7WbjDXkrh9z7o9aGk6ny9a5DRs4Hahw+FeD\\r\\nT77tfYkruAF3AT2C8gF\\/5xRJUqtGyjq1am4S9g==\\r\\n\",\"show\":\"off\",\"matkhau\":\"UJKqhWNZz7bTc7xv\\/n6Q+u90LYy0LNCPDNOtW0BSlrrh8CM\\/HX82RSDe5QL3IG0dEk0+YDoFjssX\\r\\nIQVfoBMjDRHTvKR65q5NBIP8MrAttMVQ1apao0PW8992Ta68hJbsOD3np4YQeF\\/6fjIo0hJUXga8\\r\\n7AcgVW2mQq2z8uYtK0zotdI1d2Me9HaSpLPNBVMMCzZdzD7mxoridpvhyel8oN\\/L\\/\\/8Nj8Ck3Fg0\\r\\nZAuKjCzDNsGtqoo0NTW\\/YpL\\/hHpzY5toGD+En+LRi7WbjDXkrh9z7o9aGk6ny9a5DRs4Hahw+FeD\\r\\nT77tfYkruAF3AT2C8gF\\/5xRJUqtGyjq1am4S9g==\\r\\n\"}]}',9000,9000,'1736603161','1736603161'),(13,50,'tai-khoan-lien-minh-huyen-thoai','chicken','chicken','{\"name_product\":\"T\\u00e0i Kho\\u1ea3n Li\\u00ean Minh Huy\\u1ec1n Tho\\u1ea1i\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"RHrWVrWZGglE8+P0\\/H6Apf9G7Aj3Kph7rGi6\\/JzRatGsvle59JzZhR47TSDR1C0ODe1yHPD6II51\\r\\nNv7\\/qaRRzR9fIG5Z7d8VzgtkbOGgmgaPujAgbDkEoWjjqGmAMVoWkEGPO2n4C5u8o\\/zd9ITSe2Sh\\r\\ntzrdStBFrxmPCwUFayWA6Ih+dO4u5mW5hqp6ntBfSpLaETyWz40WVALyvSSxP4KhlKaWJ8edBoPk\\r\\n5GwNodYdpNmKMuyCgJGBFTJb0WcvVrhm15lBQjOy+kbk1QphDyB4bMsx+uupTvElWtR9SIaLUvXY\\r\\n0lWobSX+PPkZr7o0UxHmDPe7zKOFaRoCTesV9A==\\r\\n\",\"show\":\"off\",\"taikhoan\":\"RHrWVrWZGglE8+P0\\/H6Apf9G7Aj3Kph7rGi6\\/JzRatGsvle59JzZhR47TSDR1C0ODe1yHPD6II51\\r\\nNv7\\/qaRRzR9fIG5Z7d8VzgtkbOGgmgaPujAgbDkEoWjjqGmAMVoWkEGPO2n4C5u8o\\/zd9ITSe2Sh\\r\\ntzrdStBFrxmPCwUFayWA6Ih+dO4u5mW5hqp6ntBfSpLaETyWz40WVALyvSSxP4KhlKaWJ8edBoPk\\r\\n5GwNodYdpNmKMuyCgJGBFTJb0WcvVrhm15lBQjOy+kbk1QphDyB4bMsx+uupTvElWtR9SIaLUvXY\\r\\n0lWobSX+PPkZr7o0UxHmDPe7zKOFaRoCTesV9A==\\r\\n\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"Q+EHuHqGhGKwlKenFgYagEW2nTcVvdD9BOG4f8AqMsOZOUdqo018HWo2yureQZWymYQaDv5fI3C3\\r\\nOxVp7IvWO29+kuAB5ouZEdlxrjaSvi7tfkHy58NlZKFWoOos+zySjbV+QyAWCKaQ7I5AxLk2TSUk\\r\\nkm3VCcPwZqiTIlTX6BPbsZIZMINN2huetrL9tlU82SzMkCfEkwh7gP0q8iFwRP5KooGsN0X+AYui\\r\\nbC5QjHH61gOTqMH5+oDYmLOYJIuf3T0R\\/cQxiKIRzforuymF+X3P\\/mardFwbvlNtcmJcmJhsMaeo\\r\\n6RhKQcxFGuR5zJGtIwQEqQ8U+VymoZyk+8hPow==\\r\\n\",\"show\":\"off\",\"matkhau\":\"Q+EHuHqGhGKwlKenFgYagEW2nTcVvdD9BOG4f8AqMsOZOUdqo018HWo2yureQZWymYQaDv5fI3C3\\r\\nOxVp7IvWO29+kuAB5ouZEdlxrjaSvi7tfkHy58NlZKFWoOos+zySjbV+QyAWCKaQ7I5AxLk2TSUk\\r\\nkm3VCcPwZqiTIlTX6BPbsZIZMINN2huetrL9tlU82SzMkCfEkwh7gP0q8iFwRP5KooGsN0X+AYui\\r\\nbC5QjHH61gOTqMH5+oDYmLOYJIuf3T0R\\/cQxiKIRzforuymF+X3P\\/mardFwbvlNtcmJcmJhsMaeo\\r\\n6RhKQcxFGuR5zJGtIwQEqQ8U+VymoZyk+8hPow==\\r\\n\"},{\"id\":2,\"label\":\"Rank\",\"type\":\"select\",\"name\":\"rank\",\"value\":\"ILAwFqWmyqzSfm4Y0o+gi\\/J9pe1w5G45Jfs2ZTz5pn4Knmv+gllJg50SzoEcCSNhIMMowIGpwTuL\\r\\nnT\\/H7W50BW+9hLLBmK0ISbcv\\/\\/fZU0YnROdu82E+A04cr5fFcuiG6GXzJmQQ3wlutK\\/0XuGQqLc9\\r\\n1uo5F91SElCzYSL\\/5hHAW2CZJe+DDCERddVRUMIAqoo3rY4OwlWUJctXhM8vzk6u+et7Hem5NTsO\\r\\nsLi\\/F+zJN38koX5colY3WIDld7EWfcSO8ZfTGyYMm+cN1b\\/8UZFrP5SpbwCoJSDdupqn+adjVUBg\\r\\n2Xu6oncKwCJyuvdPJWB73F6+Xk5\\/9Ft5+NeHYA==\\r\\n\",\"show\":\"on\",\"rank\":\"ILAwFqWmyqzSfm4Y0o+gi\\/J9pe1w5G45Jfs2ZTz5pn4Knmv+gllJg50SzoEcCSNhIMMowIGpwTuL\\r\\nnT\\/H7W50BW+9hLLBmK0ISbcv\\/\\/fZU0YnROdu82E+A04cr5fFcuiG6GXzJmQQ3wlutK\\/0XuGQqLc9\\r\\n1uo5F91SElCzYSL\\/5hHAW2CZJe+DDCERddVRUMIAqoo3rY4OwlWUJctXhM8vzk6u+et7Hem5NTsO\\r\\nsLi\\/F+zJN38koX5colY3WIDld7EWfcSO8ZfTGyYMm+cN1b\\/8UZFrP5SpbwCoJSDdupqn+adjVUBg\\r\\n2Xu6oncKwCJyuvdPJWB73F6+Xk5\\/9Ft5+NeHYA==\\r\\n\"},{\"id\":3,\"label\":\"T\\u01b0\\u1edbng\",\"type\":\"select\",\"name\":\"tuong\",\"value\":\"UnuGiplOSzAIETx9cy0m\\/s9pPkhTqB9MjgvNhC6ON6VFvZGVIQ8wYEhst2mVZNRiq6lF4mXHCuog\\r\\npIqdGlbX0nJbTDndU3lv9qSdEv3NXsreG0O7NVTVjnXJmbYwNwU9NPtDp2i\\/\\/J4k1T1PC0gSCFeD\\r\\n8XkL50l7eFdtmKLGsfueR93WYgueOyUVsUZAnp1iYX2\\/aOVe6O++GlgzaCCKtyX6xqX1fpSTkAiy\\r\\naPV5WwWeOXCa06jGKv8wW\\/dXHcPv6nJeoAuTxzt8aYkoRlVmsR+\\/i2dPFm58GEwsSiaRFC++kgnZ\\r\\nqZu\\/YkTWzRCt7S2KtGjerxaDPbPQ6zITqTse5g==\\r\\n\",\"show\":\"on\",\"tuong\":\"UnuGiplOSzAIETx9cy0m\\/s9pPkhTqB9MjgvNhC6ON6VFvZGVIQ8wYEhst2mVZNRiq6lF4mXHCuog\\r\\npIqdGlbX0nJbTDndU3lv9qSdEv3NXsreG0O7NVTVjnXJmbYwNwU9NPtDp2i\\/\\/J4k1T1PC0gSCFeD\\r\\n8XkL50l7eFdtmKLGsfueR93WYgueOyUVsUZAnp1iYX2\\/aOVe6O++GlgzaCCKtyX6xqX1fpSTkAiy\\r\\naPV5WwWeOXCa06jGKv8wW\\/dXHcPv6nJeoAuTxzt8aYkoRlVmsR+\\/i2dPFm58GEwsSiaRFC++kgnZ\\r\\nqZu\\/YkTWzRCt7S2KtGjerxaDPbPQ6zITqTse5g==\\r\\n\"},{\"id\":4,\"label\":\"Trang ph\\u1ee5c\",\"type\":\"select\",\"name\":\"trangphuc\",\"value\":\"EKaLJ7tpzT7Mw7AgO1bxztgezj0\\/0W5oVSuknKLAHc080IPKjV6YiFU19A6CJnIql\\/CMRoeM7hTA\\r\\nSZ4+v8IL9WK2z74Yh4OvRO\\/ruDGE\\/Jp4cklvlz0t2Zl3qfVSENM5geysTWXCtVSVGqomvMOTuG9y\\r\\nh3Xldw84dGBIKdu3ZYIb\\/se0L6Brd+u\\/CczR\\/qsVfqiF6mlsLLQMn30UGhaAzTlKffhox9NcsZjZ\\r\\nWH6fpd9EVPlVmURAQxp6KL\\/DO0uz1DEOcCG5sA1Y2AcAJis5yQKnN+\\/UWcyuvKuWqIEJLYiu3teQ\\r\\nBGHg+RhnhPUMykf1gfLYJvs24ffBIXrwjbB9Yg==\\r\\n\",\"show\":\"on\",\"trangphuc\":\"EKaLJ7tpzT7Mw7AgO1bxztgezj0\\/0W5oVSuknKLAHc080IPKjV6YiFU19A6CJnIql\\/CMRoeM7hTA\\r\\nSZ4+v8IL9WK2z74Yh4OvRO\\/ruDGE\\/Jp4cklvlz0t2Zl3qfVSENM5geysTWXCtVSVGqomvMOTuG9y\\r\\nh3Xldw84dGBIKdu3ZYIb\\/se0L6Brd+u\\/CczR\\/qsVfqiF6mlsLLQMn30UGhaAzTlKffhox9NcsZjZ\\r\\nWH6fpd9EVPlVmURAQxp6KL\\/DO0uz1DEOcCG5sA1Y2AcAJis5yQKnN+\\/UWcyuvKuWqIEJLYiu3teQ\\r\\nBGHg+RhnhPUMykf1gfLYJvs24ffBIXrwjbB9Yg==\\r\\n\"},{\"id\":5,\"label\":\"Linh th\\u00fa\",\"type\":\"select\",\"name\":\"linhthu\",\"value\":\"HOhmP39swts6m0GpWcfGzSWIbil0FEsQW9wCTkB4jH0Nj6abP7LQ8HdVPFGB7B1c63MRuXYGgAlk\\r\\nd8fnSHJYq7pBC445a8GPdqF8+Fy4AC7XfZ4OHVOGqnywu84QwFNza6cH6+tSWFyFr1DPY3sTKNcb\\r\\n4yAkCKSujAX4J0o86vr24ALqsz+qquFzlR8ve04ZG9uCz33yw1A+2bYcpf+HmAGrLnxQOoge3xRp\\r\\nS5xKfe5HDiHnvXmsmLWULFD66y25hAIc1fWPn47mQdtjP\\/lDKuMedYbdz8tH1HA7YYZUMQf+Islf\\r\\nDXbLS+YtNYT2mUVZH8GNdivzgEdXAXGl+6zEXg==\\r\\n\",\"show\":\"on\",\"linhthu\":\"HOhmP39swts6m0GpWcfGzSWIbil0FEsQW9wCTkB4jH0Nj6abP7LQ8HdVPFGB7B1c63MRuXYGgAlk\\r\\nd8fnSHJYq7pBC445a8GPdqF8+Fy4AC7XfZ4OHVOGqnywu84QwFNza6cH6+tSWFyFr1DPY3sTKNcb\\r\\n4yAkCKSujAX4J0o86vr24ALqsz+qquFzlR8ve04ZG9uCz33yw1A+2bYcpf+HmAGrLnxQOoge3xRp\\r\\nS5xKfe5HDiHnvXmsmLWULFD66y25hAIc1fWPn47mQdtjP\\/lDKuMedYbdz8tH1HA7YYZUMQf+Islf\\r\\nDXbLS+YtNYT2mUVZH8GNdivzgEdXAXGl+6zEXg==\\r\\n\"}]}',80000,80000,'1738764371','1738764371');
/*!40000 ALTER TABLE `history_buy` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` text DEFAULT NULL,
  `trans_id` text DEFAULT NULL,
  `payment_method` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `amount` text DEFAULT NULL,
  `create_time` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoices`
--

LOCK TABLES `invoices` WRITE;
/*!40000 ALTER TABLE `invoices` DISABLE KEYS */;
/*!40000 ALTER TABLE `invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `log_balance`
--

DROP TABLE IF EXISTS `log_balance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `log_balance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `money_before` text DEFAULT NULL,
  `money_change` text DEFAULT NULL,
  `money_after` text DEFAULT NULL,
  `time` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `user_id` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `log_balance`
--

LOCK TABLES `log_balance` WRITE;
/*!40000 ALTER TABLE `log_balance` DISABLE KEYS */;
INSERT INTO `log_balance` (`id`, `money_before`, `money_change`, `money_after`, `time`, `content`, `user_id`) VALUES (1,'10000000','100000','9900000','2024/09/04 00:07:55','Mua gói #Gói Cao Thủ','1'),(2,'9900000','100000','9800000','2024/09/06 10:27:04','Mua gói #Gói Cao Thủ','1'),(3,'1000000','100000','900000','2024/10/26 09:36:20','Mua tài khoản #1 Garena Liên Quân Mobile','2'),(4,'900000','20000','880000','2025/01/10 19:38:21','Mua tài khoản #48 Garena Liên Quân Mobile','2'),(5,'880000','9000','871000','2025/01/10 19:43:18','Mua tài khoản #47 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2','2'),(6,'871000','9000','862000','2025/01/10 19:43:26','Mua tài khoản #45 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2','2'),(7,'862000','100000','762000','2025/01/11 20:13:55','Mua gói #Gói Cao Thủ','2'),(8,'762000','9000','753000','2025/01/11 20:20:54','Mua tài khoản #44 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2','2'),(9,'753000','9000','744000','2025/01/11 20:22:15','Mua tài khoản #43 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2','2'),(10,'744000','9000','735000','2025/01/11 20:37:58','Mua tài khoản #42 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2','2'),(11,'735000','9000','726000','2025/01/11 20:39:48','Mua tài khoản #37 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2','2'),(12,'726000','9000','717000','2025/01/11 20:40:18','Mua tài khoản #34 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2','2'),(13,'717000','9000','708000','2025/01/11 20:43:36','Mua tài khoản #46 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2','2'),(14,'708000','9000','699000','2025/01/11 20:44:22','Mua tài khoản #41 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2','2'),(15,'699000','9000','690000','2025/01/11 20:46:01','Mua tài khoản #40 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2','2'),(16,'690000','80000','610000','2025/02/05 21:06:11','Mua tài khoản #50 Tài Khoản Liên Minh Huyền Thoại','2');
/*!40000 ALTER TABLE `log_balance` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `log_ref`
--

DROP TABLE IF EXISTS `log_ref`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `log_ref` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT 0,
  `sotientruoc` int(11) DEFAULT 0,
  `sotienthaydoi` int(11) DEFAULT 0,
  `sotienhientai` int(11) DEFAULT 0,
  `reason` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `log_ref`
--

LOCK TABLES `log_ref` WRITE;
/*!40000 ALTER TABLE `log_ref` DISABLE KEYS */;
INSERT INTO `log_ref` (`id`, `user_id`, `sotientruoc`, `sotienthaydoi`, `sotienhientai`, `reason`, `created_at`) VALUES (8,4557,100000000,100000,99900000,'Rút số dư hoa hồng #782G9V','2024-05-29 17:37:20');
/*!40000 ALTER TABLE `log_ref` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logs`
--

DROP TABLE IF EXISTS `logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `ip` text DEFAULT NULL,
  `device` text DEFAULT NULL,
  `create_date` text DEFAULT NULL,
  `action` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=118 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logs`
--

LOCK TABLES `logs` WRITE;
/*!40000 ALTER TABLE `logs` DISABLE KEYS */;
INSERT INTO `logs` (`id`, `user_id`, `ip`, `device`, `create_date`, `action`) VALUES (1,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36','2024/09/04 00:06:34','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(2,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36','2024/09/04 00:07:40','Thêm sản phẩm (Gói Cao Thủ) vào hệ thống.'),(3,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36','2024/09/04 00:07:55','Mua dịch vụ Gói Cao Thủ'),(4,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36','2024/09/04 00:08:05','Cập nhật đơn hàng cày thuê (ID 11) với trạng thái completed và ghi chú '),(5,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36','2024/09/04 00:20:43','Thực hiện xóa sản phẩm [Gói Cao Thủ] ra khỏi hệ thống'),(6,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36','2024/09/04 00:20:58','Thêm sản phẩm (Gói Cao Thủ) vào hệ thống.'),(7,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36','2024/09/04 00:32:23','Thêm sản phẩm (Gói Tinh Anh) vào hệ thống.'),(8,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36','2024/09/06 10:26:02','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(9,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36','2024/09/06 10:27:04','Mua dịch vụ Gói Cao Thủ'),(10,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36','2024/09/06 10:27:55','Cập nhật đơn hàng cày thuê (ID 12) với trạng thái processing và ghi chú '),(11,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36','2024/09/06 10:28:09','Cập nhật đơn hàng cày thuê (ID 12) với trạng thái completed và ghi chú '),(12,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36','2024/09/25 16:07:16','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(13,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36','2024/09/25 16:21:24','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(14,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36','2024/09/25 16:27:40','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(15,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36','2024/09/26 10:21:51','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(16,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36','2024/09/26 11:04:56','Nhận 11 Quân huy từ sự kiện lúc 2024/09/26 11:04:56'),(17,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36','2024/09/26 11:07:39','Nhận 11 Quân huy từ sự kiện lúc 2024/09/26 11:07:39'),(18,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36','2024/09/26 11:07:42','Nhận 11 Quân huy từ sự kiện lúc 2024/09/26 11:07:42'),(19,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36','2024/09/26 11:08:11','Nhận 47 Quân huy từ sự kiện lúc 2024/09/26 11:08:11'),(20,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36','2024/09/26 11:12:59','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(21,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36','2024/09/26 11:13:02','Nhận 42 Quân huy từ sự kiện lúc 2024/09/26 11:13:02'),(22,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/24 11:56:57','Tài khoản của bạn đã bị tạm khoá do đang nhập sai nhiều lần'),(23,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/24 11:56:59','Tài khoản của bạn đã bị tạm khoá do đang nhập sai nhiều lần'),(24,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/24 11:56:59','Tài khoản của bạn đã bị tạm khoá do đang nhập sai nhiều lần'),(25,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/24 11:57:00','Tài khoản của bạn đã bị tạm khoá do đang nhập sai nhiều lần'),(26,1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/24 12:06:32','Tài khoản của bạn đã bị tạm khoá do đang nhập sai nhiều lần'),(27,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/25 09:03:04','Update Table Category (ID 1)'),(28,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/25 09:05:06','Thêm ngăn tài khoản game Garena Liên Quân Mobile '),(29,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/25 09:05:22','Update Table SubCategory (ID 57)'),(30,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/26 08:53:38','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(31,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/26 08:59:26','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(32,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/26 09:09:41','Thêm bài viết Về chúng tôi vào hệ thống.'),(33,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/26 09:12:20','Cập nhật bài viết Về chúng tôi'),(34,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/26 09:12:53','Thêm bài viết Chính sách bán hàng vào hệ thống.'),(35,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/26 09:23:10','Chỉnh sửa danh mục Garena Liên Quân Mobile'),(36,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/26 09:24:48','Thêm tài khoản Garena Liên Quân Mobile'),(37,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/26 09:24:57','Nhận 20 Quân huy từ sự kiện lúc 2024/10/26 09:24:57'),(38,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/26 09:36:20','Mua tài khoản #1 Garena Liên Quân Mobile'),(39,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/26 10:05:43','Thêm tài khoản Garena Liên Quân Mobile'),(40,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36','2024/10/26 18:08:21','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(41,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2024/11/20 17:04:14','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(42,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2024/11/22 09:43:42','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(43,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2024/11/22 10:18:01','Thêm 45 tài khoản RAMDOM ACC TỘC V4 100% CÓ MOCHI V2'),(44,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2024/11/22 10:19:39','Update Table Spin (ID 9)'),(45,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2024/11/22 10:19:39','Update Table Spin (ID 9)'),(46,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2024/11/27 18:04:39','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(47,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/03 19:35:05','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(48,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/03 19:35:34','Thực hiện xóa tài khoản [#1] ra khỏi hệ thống'),(49,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/03 19:35:36','Thực hiện xóa tài khoản [#2] ra khỏi hệ thống'),(50,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/03 19:36:03','Chỉnh sửa danh mục Garena Liên Quân Mobile'),(51,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/03 19:36:45','Thêm tài khoản Garena Liên Quân Mobile'),(52,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/10 19:37:32','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(53,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/10 19:38:21','Mua tài khoản #48 Garena Liên Quân Mobile'),(54,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/10 19:43:18','Mua tài khoản #47 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2'),(55,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/10 19:43:26','Mua tài khoản #45 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2'),(56,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/10 19:52:33','Thực hiện xóa tài khoản đã bán [#3] ra khỏi hệ thống'),(57,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/10 19:56:03','Thực hiện xóa tài khoản đã bán [#2] ra khỏi hệ thống'),(58,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/10 19:56:55','Thực hiện xóa tài khoản đã bán [#4] ra khỏi hệ thống'),(59,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/10 20:51:28','Thực hiện xóa tài khoản [#39] ra khỏi hệ thống'),(60,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/10 20:51:28','Thực hiện xóa tài khoản [#38] ra khỏi hệ thống'),(61,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/10 21:02:37','Thực hiện xóa toàn bộ tài khoản đã bán ra khỏi hệ thống'),(62,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/11 20:12:44','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(63,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/11 20:13:55','Mua dịch vụ Gói Cao Thủ'),(64,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/11 20:14:32','Cập nhật đơn hàng đã hoàn thành cày thuê (ID 13) với trạng thái completed và ghi chú '),(65,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/11 20:20:54','Mua tài khoản #44 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2'),(66,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/11 20:22:15','Mua tài khoản #43 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2'),(67,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/11 20:37:59','Mua tài khoản #42 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2'),(68,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/11 20:39:49','Mua tài khoản #37 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2'),(69,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/11 20:40:19','Mua tài khoản #34 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2'),(70,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/11 20:43:37','Mua tài khoản #46 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2'),(71,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/11 20:44:23','Mua tài khoản #41 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2'),(72,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2025/01/11 20:46:02','Mua tài khoản #40 RAMDOM ACC TỘC V4 100% CÓ MOCHI V2'),(73,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/02 20:40:09','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(74,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/02 20:50:40','Thực hiện xóa toàn bộ tài khoản đã bán ra khỏi hệ thống'),(75,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/02 20:50:57','Thực hiện xóa tài khoản [#26] ra khỏi hệ thống'),(76,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/02 20:51:26','Thực hiện xóa tài khoản [#25] ra khỏi hệ thống'),(77,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/02 20:51:26','Thực hiện xóa tài khoản [#27] ra khỏi hệ thống'),(78,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/03 10:30:27','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(79,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/03 10:49:40','Thực hiện xóa thành viên [dsadsada] ra khỏi hệ thống'),(80,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/03 10:50:17','Thực hiện xóa thành viên [fdsfds] ra khỏi hệ thống'),(81,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/03 10:50:17','Thực hiện xóa thành viên [fdsfs] ra khỏi hệ thống'),(82,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/03 11:09:15','Thực hiện xóa thành viên [fdsfs] ra khỏi hệ thống'),(83,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/03 11:09:15','Thực hiện xóa thành viên [dsadsada] ra khỏi hệ thống'),(84,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/04 13:11:45','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(85,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/04 13:12:17','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(86,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/04 13:19:43','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(87,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/04 13:19:51','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(88,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/04 13:40:15','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(89,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/04 20:41:04','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(90,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/04 20:49:01','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(91,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/05 10:50:43','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(92,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/05 10:59:43','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(93,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/05 11:04:44','Cập nhật mật khẩu cá nhân'),(94,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/05 11:05:48','Cập nhật mật khẩu cá nhân'),(95,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/05 11:07:40','Cập nhật mật khẩu cá nhân'),(96,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/05 11:07:45','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(97,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/05 12:30:31','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(98,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/05 12:31:16','Thêm tài khoản MUA NICK FREE FIRE SIÊU RẺ'),(99,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/05 12:31:40','Thực hiện xóa tài khoản [#49] ra khỏi hệ thống'),(100,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/05 12:32:22','Thêm tài khoản Tài Khoản Liên Minh Huyền Thoại'),(101,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/05 20:05:03','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(102,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/05 20:06:05','Thêm chiến dịch flash sale (fdsfds) vào hệ thống.'),(103,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/05 21:02:33','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(104,2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','2025/02/05 21:06:13','Mua tài khoản #50 Tài Khoản Liên Minh Huyền Thoại'),(105,9,'118.70.99.194','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','2026/01/09 15:50:55','Thực hiện xóa ngân hàng [MB] ra khỏi hệ thống'),(106,9,'118.70.99.194','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','2026/01/09 15:59:35','Thực hiện nạp thẻ Serial: 20002156571714 - Pin: 557155761651562'),(107,9,'118.70.99.194','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','2026/01/09 16:01:56','Thêm chuyên mục (tessst) vào hệ thống.'),(108,9,'118.70.99.194','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','2026/01/09 16:04:02','Update Table Category (ID 8)'),(109,9,'118.70.99.194','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','2026/01/09 16:05:03','Thêm ngăn tài khoản game huhuuu '),(110,9,'118.70.99.194','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','2026/01/09 16:05:53','Update Table SubCategory (ID 58)'),(111,9,'118.70.99.194','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','2026/01/09 16:06:52','Thêm tài khoản huhuuu'),(112,9,'118.70.99.194','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','2026/01/09 16:07:49','Thực hiện xóa Chuyên mục [tessst] ra khỏi hệ thống'),(113,9,'118.70.99.194','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','2026/01/09 16:08:27','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(114,9,'118.70.99.194','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','2026/01/09 16:11:49','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(115,9,'118.70.99.194','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','2026/01/09 17:24:14','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(116,9,'118.70.99.194','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','2026/01/10 00:50:59','Đăng nhập vào hệ thống bằng phương thức tài khoản'),(117,9,'118.70.99.195','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','2026/01/10 12:16:24','Đăng nhập vào hệ thống bằng phương thức tài khoản');
/*!40000 ALTER TABLE `logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `options`
--

DROP TABLE IF EXISTS `options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `options` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `key` varchar(255) DEFAULT NULL,
  `value` longtext DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=117 DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `options`
--

LOCK TABLES `options` WRITE;
/*!40000 ALTER TABLE `options` DISABLE KEYS */;
INSERT INTO `options` (`id`, `key`, `value`) VALUES (1,'title','Shop acc game liên quân uy tín giá rẻ, bảo hành trọn đời, nhiều minigame event hấp dẫn, rút quân huy tự động, hỗ trợ 24/24.'),(2,'description','Shop Game Liên Quân Uy Tín Giá Rẻ Số 1 Việt Nam. Cung Cấp Acc Giá Rẻ Nhất Thị Trường. Nhận Quân Huy, Skin Vip Và Nick Xịn Xò Miễn Phí Hàng Ngày'),(3,'keywords',''),(4,'author',''),(5,'email_smtp','cskh.sieuthicode@gmail.com'),(6,'pass_email_smtp',''),(11,'noidung_naptien','NAPTIEN_'),(12,'thongbao',''),(13,'anhbia','/upload/theme/OLCXS.png'),(14,'favicon','/upload/theme/PM9EKC3RWG.png'),(17,'logo','/upload/theme/WVKBC.png'),(18,'chinhsach','<p>Báº°NG VIá»†C Sá»¬ Dá»¤NG C&Aacute;C Dá»CH Vá»¤ HOáº¶C Má» Má»˜T T&Agrave;I KHOáº¢N, Báº N CHO BIáº¾T Ráº°NG Báº N CHáº¤P NHáº¬N, KH&Ocirc;NG R&Uacute;T Láº I, C&Aacute;C ÄIá»€U KHOáº¢N Dá»CH Vá»¤ N&Agrave;Y. Náº¾U Báº N KH&Ocirc;NG Äá»’NG &Yacute; Vá»I C&Aacute;C ÄIá»€U KHOáº¢N N&Agrave;Y, VUI L&Ograve;NG KH&Ocirc;NG Sá»¬ Dá»¤NG C&Aacute;C Dá»CH Vá»¤ Cá»¦A CH&Uacute;NG T&Ocirc;I HAY TRUY Cáº¬P TRANG WEB. Náº¾U Báº N DÆ¯á»I 18 TUá»”I HOáº¶C &quot;Äá»˜ TUá»”I TRÆ¯á»NG TH&Agrave;NH&quot;PH&Ugrave; Há»¢P á» NÆ I Báº N Sá»NG, Báº N PHáº¢I XIN PH&Eacute;P CHA Máº¸ HOáº¶C NGÆ¯á»œI GI&Aacute;M Há»˜ Há»¢P PH&Aacute;P Äá»‚ Má» Má»˜T T&Agrave;I KHOáº¢N V&Agrave; CHA Máº¸ HOáº¶C NGÆ¯á»œI GI&Aacute;M Há»˜ Há»¢P PH&Aacute;P PHáº¢I Äá»’NG &Yacute; Vá»I C&Aacute;C ÄIá»€U KHOáº¢N Dá»CH Vá»¤ N&Agrave;Y. Náº¾U Báº N KH&Ocirc;NG BIáº¾T Báº N C&Oacute; THUá»˜C &quot;Äá»˜ TUá»”I TRÆ¯á»NG TH&Agrave;NH&quot; á» NÆ I Báº N Sá»NG HAY KH&Ocirc;NG, HOáº¶C KH&Ocirc;NG HIá»‚U PHáº¦N N&Agrave;Y, VUI L&Ograve;NG KH&Ocirc;NG Táº O T&Agrave;I KHOáº¢N CHO Äáº¾N KHI Báº N Ä&Atilde; NHá»œ CHA Máº¸ HOáº¶C NGÆ¯á»œI GI&Aacute;M Há»˜ Há»¢P PH&Aacute;P Cá»¦A Báº N GI&Uacute;P Äá» . Náº¾U Báº N L&Agrave; CHA Máº¸ HOáº¶C NGÆ¯á»œI GI&Aacute;M Há»˜ Há»¢P PH&Aacute;P Cá»¦A Má»˜T TRáºº Vá» TH&Agrave;NH NI&Ecirc;N MUá»N Táº O Má»˜T T&Agrave;I KHOáº¢N, Báº N PHáº¢I CHáº¤P NHáº¬N C&Aacute;C ÄIá»€U KHOáº¢N Dá»CH Vá»¤ N&Agrave;Y THAY Máº¶T CHO TRáºº Vá» TH&Agrave;NH NI&Ecirc;N Ä&Oacute; V&Agrave; Báº N Sáº¼ CHá»U TR&Aacute;CH NHIá»†M Äá»I Vá»I Táº¤T Cáº¢ HOáº T Äá»˜NG Sá»¬ Dá»¤NG T&Agrave;I KHOáº¢N HAY C&Aacute;C Dá»CH Vá»¤, BAO Gá»’M C&Aacute;C GIAO Dá»CH MUA H&Agrave;NG DO TRáºº Vá» TH&Agrave;NH NI&Ecirc;N THá»°C HIá»†N, CHO D&Ugrave; T&Agrave;I KHOáº¢N Cá»¦A TRáºº Vá» TH&Agrave;NH NI&Ecirc;N Ä&Oacute; ÄÆ¯á»¢C Má» V&Agrave;O L&Uacute;C N&Agrave;Y HAY ÄÆ¯á»¢C Táº O SAU N&Agrave;Y V&Agrave; CHO D&Ugrave; TRáºº Vá» TH&Agrave;NH NI&Ecirc;N C&Oacute; ÄÆ¯á»¢C Báº N GI&Aacute;M S&Aacute;T TRONG GIAO Dá»CH MUA H&Agrave;NG Ä&Oacute; HAY KH&Ocirc;NG.</p>\r\n'),(27,'minrut_ctv','10000'),(28,'ck_con','15'),(29,'status_withdraw_ctv','1'),(30,'popup_home','<p style=\"text-align:center\">&nbsp;</p>\r\n\r\n<p style=\"text-align:center\"><span style=\"color:#2c3e50\"><img alt=\"\" src=\"https://i.imgur.com/TLxzCDb.jpg\" /></span></p>\r\n'),(31,'hotline',''),(32,'email',''),(33,'theme_color','#007ea8'),(34,'notice_withdraw_ctv','<p>dsa</p>\r\n'),(42,'listbank_ctv','mbbank\r\nacb'),(43,'notice_home','<p style=\"text-align:center\"><strong>T&agrave;i Khoản Blox Fruit Giảm Tới 70% - Sở Hữu Tộc v4 V&agrave; Full Gear Chỉ Từ</strong></p>\r\n'),(44,'card_partner_id',''),(45,'card_partner_key',''),(46,'card_url_api','https://thesieure.com/chargingws/v2'),(47,'bank_status','1'),(53,'status_minigame','1'),(54,'thumb_items','/upload/theme/thumb_6A0.png'),(55,'status_items','1'),(56,'unit','Quân huy'),(57,'min_withdraw','200'),(58,'max_withdraw','1000'),(59,'notice_minigame','Với hàng ngàn tài khoản phần quà đang chờ bạn'),(60,'fake_items','130'),(61,'noidungnap','hd'),(62,'card_status','1'),(63,'status_login_google','0'),(64,'display_api_mbbank','1'),(65,'page_policy','<p><strong>Ch&iacute;nh s&aacute;ch bảo mật</strong></p>\r\n\r\n<p>Ch&uacute;ng t&ocirc;i đặt rất nhiều gi&aacute; trị v&agrave;o việc bảo vệ th&ocirc;ng tin c&aacute; nh&acirc;n của bạn. Ch&iacute;nh s&aacute;ch quyền ri&ecirc;ng tư n&agrave;y giải th&iacute;ch c&aacute;ch ch&uacute;ng t&ocirc;i thu thập, sử dụng v&agrave; bảo vệ th&ocirc;ng tin c&aacute; nh&acirc;n của bạn khi bạn sử dụng dịch vụ của ch&uacute;ng t&ocirc;i.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><strong>Thu thập v&agrave; sử dụng th&ocirc;ng tin</strong></p>\r\n\r\n<p>Khi bạn sử dụng trang web của ch&uacute;ng t&ocirc;i hoặc tương t&aacute;c với c&aacute;c dịch vụ của ch&uacute;ng t&ocirc;i, ch&uacute;ng t&ocirc;i c&oacute; thể thu thập một số th&ocirc;ng tin c&aacute; nh&acirc;n nhất định từ bạn. Điều n&agrave;y c&oacute; thể bao gồm t&ecirc;n, địa chỉ email, số điện thoại, địa chỉ v&agrave; th&ocirc;ng tin kh&aacute;c m&agrave; bạn cung cấp khi đăng k&yacute; hoặc sử dụng dịch vụ của ch&uacute;ng t&ocirc;i.</p>\r\n\r\n<p>Ch&uacute;ng t&ocirc;i c&oacute; thể sử dụng th&ocirc;ng tin c&aacute; nh&acirc;n của bạn để:</p>\r\n\r\n<ul>\r\n	<li>Cung cấp v&agrave; duy tr&igrave; dịch vụ</li>\r\n	<li>Th&ocirc;ng b&aacute;o về những thay đổi đối với dịch vụ của ch&uacute;ng t&ocirc;i</li>\r\n	<li>Giải quyết vấn đề hoặc tranh chấp</li>\r\n	<li>Theo d&otilde;i v&agrave; ph&acirc;n t&iacute;ch việc sử dụng dịch vụ của ch&uacute;ng t&ocirc;i</li>\r\n	<li>N&acirc;ng cao trải nghiệm người d&ugrave;ng</li>\r\n</ul>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><strong>Bảo vệ</strong></p>\r\n\r\n<p>Ch&uacute;ng t&ocirc;i cam kết bảo vệ th&ocirc;ng tin c&aacute; nh&acirc;n của bạn v&agrave; c&oacute; c&aacute;c biện ph&aacute;p bảo mật th&iacute;ch hợp để đảm bảo th&ocirc;ng tin của bạn được giữ an to&agrave;n khi bạn truy cập trang web của ch&uacute;ng t&ocirc;i.</p>\r\n\r\n<p>Tuy nhi&ecirc;n, h&atilde;y nhớ rằng kh&ocirc;ng c&oacute; phương thức truyền th&ocirc;ng tin n&agrave;o qua internet hoặc phương tiện điện tử l&agrave; an to&agrave;n hoặc đ&aacute;ng tin cậy 100%. Mặc d&ugrave; ch&uacute;ng t&ocirc;i cố gắng bảo vệ th&ocirc;ng tin c&aacute; nh&acirc;n của bạn nhưng ch&uacute;ng t&ocirc;i kh&ocirc;ng thể đảm bảo hoặc đảm bảo t&iacute;nh bảo mật của bất kỳ th&ocirc;ng tin n&agrave;o bạn gửi cho ch&uacute;ng t&ocirc;i hoặc từ c&aacute;c dịch vụ của ch&uacute;ng t&ocirc;i. v&agrave; bạn phải tự chịu rủi ro n&agrave;y.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><strong>Li&ecirc;n kết đến c&aacute;c trang web kh&aacute;c</strong></p>\r\n\r\n<p>Trang web của ch&uacute;ng t&ocirc;i c&oacute; thể chứa c&aacute;c li&ecirc;n kết đến c&aacute;c trang web kh&aacute;c kh&ocirc;ng do ch&uacute;ng t&ocirc;i điều h&agrave;nh. Nếu bạn nhấp v&agrave;o li&ecirc;n kết của b&ecirc;n thứ ba, bạn sẽ được chuyển hướng đến trang web của b&ecirc;n thứ ba đ&oacute;. Ch&uacute;ng t&ocirc;i khuy&ecirc;n bạn n&ecirc;n xem lại Ch&iacute;nh s&aacute;ch quyền ri&ecirc;ng tư của mọi trang web bạn truy cập v&igrave; ch&uacute;ng t&ocirc;i kh&ocirc;ng c&oacute; quyền kiểm so&aacute;t hoặc chịu tr&aacute;ch nhiệm đối với c&aacute;c hoạt động hoặc nội dung về quyền ri&ecirc;ng tư của c&aacute;c trang web hoặc dịch vụ của b&ecirc;n thứ ba. .</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><strong>Thay đổi ch&iacute;nh s&aacute;ch quyền ri&ecirc;ng tư</strong></p>\r\n\r\n<p>Đ&ocirc;i khi, ch&uacute;ng t&ocirc;i c&oacute; thể cập nhật Ch&iacute;nh s&aacute;ch quyền ri&ecirc;ng tư n&agrave;y m&agrave; kh&ocirc;ng cần th&ocirc;ng b&aacute;o trước. Mọi thay đổi sẽ được đăng l&ecirc;n trang n&agrave;y v&agrave; được &aacute;p dụng ngay sau khi ch&uacute;ng được đăng. Bằng việc tiếp tục sử dụng dịch vụ của ch&uacute;ng t&ocirc;i sau khi những thay đổi n&agrave;y được đăng, bạn đồng &yacute; với những thay đổi đ&oacute;.</p>\r\n'),(66,'notice_items','<p><strong>Hệ thống nạp ho&agrave;n to&agrave;n&nbsp;tự động.</strong><br />\r\n- Ae chọn số tiền nạp sẽ nhận được số GP tương ứng.<br />\r\n- Sau khi thanh to&aacute;n. GP sẽ được chuyển v&agrave;o t&agrave;i khoản để người chơi&nbsp;tự quy đổi sang Zeni&nbsp;v&agrave;o Game.<br />\r\n- Để kiểm tra GP hiện tại c&aacute;c bạn click v&agrave;o&nbsp;<a href=\"https://vngates.com/\">Đ&Acirc;Y</a><br />\r\n<br />\r\n<strong>V&eacute; vận may:</strong><br />\r\nVới mỗi đơn l&agrave; bội số của&nbsp;<strong>200.000đ</strong>, bạn sẽ nhận được 1 v&eacute; thử vận may.<br />\r\n<em>*Hiện v&eacute; thử vận may đang bảo tr&igrave;, t&iacute; sẽ cộng lại cho ae đ&atilde; nạp h&ocirc;m nay*</em><br />\r\n<br />\r\n<strong>Giftcode Daily V&otilde; Đ&agrave;i&nbsp;T9&nbsp;l&agrave; g&igrave;:</strong><br />\r\n- Với mỗi đơn tr&ecirc;n&nbsp;<strong>500.000đ</strong>, bạn sẽ nhận được&nbsp;1<strong>&nbsp;GIFTCODE THẦN LINH</strong><br />\r\n- Mỗi nh&acirc;n vật chỉ sử dụng được 1 lần.<br />\r\n- Hạn sử dụng: 30/11/2023.<br />\r\n- Code bao gồm:&nbsp;<strong>&nbsp;5 Rương Đ&aacute;&nbsp;+ 3.000.000 XU&nbsp;+&nbsp;20 Đ&ugrave;i G&agrave;&nbsp;+&nbsp;Danh hiệu Si&ecirc;u Nh&acirc;n</strong></p>\r\n'),(67,'display_api_zalopay','1'),(68,'affiliate_status','0'),(69,'status_flash_sale','1'),(70,'title_shop_items','DỊCH VỤ VDTT - NẠP GAME TỰ ĐỘNG'),(71,'zalo','1000'),(72,'facebook',''),(73,'telegram',''),(74,'status_demo','0'),(75,'money_api_vcb','30000'),(78,'notice_topnap','<p><strong>TOP Nạp Thẻ Chốt V&agrave;o Ng&agrave;y Cuối Th&aacute;ng:</strong></p>\r\n\r\n<p><span style=\"color:#e74c3c\"><strong>TOP 1: 15.000 QU&Acirc;N HUY</strong></span></p>\r\n\r\n<p><span style=\"color:#e74c3c\"><strong>TOP 2: 10.000 QU&Acirc;N HUY</strong></span></p>\r\n\r\n<p><span style=\"color:#e74c3c\"><strong>TOP 3: 5.000 QU&Acirc;N HUY</strong></span></p>\r\n\r\n<p><span style=\"color:#e74c3c\"><strong>TOP 4: 3.000 QU&Acirc;N HUY</strong></span></p>\r\n\r\n<p><span style=\"color:#e74c3c\"><strong>TOP 5: 1.000 QU&Acirc;N HUY</strong></span></p>\r\n\r\n<p><strong>Shop Sẽ Chọn Th&ecirc;m 30 Bạn Ngẫu</strong></p>\r\n'),(79,'status_captcha','0'),(80,'secret_key','6Ld9eokpAAAAAErqv0TBwTMGDTz92iXLivM40sND'),(81,'site_key','6Ld9eokpAAAAADZtf6i0DL7z3vtwDSZIIyrvlI7j'),(83,'ck_ref','20'),(84,'notice_ref','<ul>\r\n	<li><span style=\"font-size:14px\"><span style=\"color:#000000\">Chia sẻ&nbsp;li&ecirc;n kết n&agrave;y l&ecirc;n mạng x&atilde; hội hoặc bạn b&egrave; của bạn.</span></span></li>\r\n	<li><span style=\"font-size:14px\"><span style=\"color:#000000\">Bạn sẽ nhận được hoa hồng khi bạn b&egrave; được bạn giới thiệu sử dụng dịch vụ của API.SIEUTHICODE.NET</span></span></li>\r\n	<li><span style=\"font-size:14px\"><span style=\"color:#000000\">Nếu bạn A nhấn v&agrave;o link tiếp thị của bạn, bạn A nạp tiền v&agrave;o hệ thống 100.000đ, bạn sẽ được hoa hồng 20% của 100.000đ l&agrave; 20.000đ</span></span></li>\r\n	<li><span style=\"font-size:14px\"><span style=\"color:#000000\">Trường hợp người được bạn giới thiệu nạp tiền sai nội dung, hệ thống sẽ kh&ocirc;ng t&iacute;nh hoa hồng, chỉ t&iacute;nh hoa hồng khi người bạn giới thiệu nạp tiền th&agrave;nh c&ocirc;ng v&agrave;o hệ thống.</span></span></li>\r\n	<li><span style=\"font-size:14px\"><span style=\"color:#000000\">Hoa hồng sẽ t&iacute;nh m&atilde;i m&atilde;i, kh&ocirc;ng giới hạn thời gian n&ecirc;n bạn y&ecirc;n t&acirc;m nh&eacute;.</span></span></li>\r\n	<li><span style=\"font-size:14px\"><span style=\"color:#000000\">Nghi&ecirc;m cấm h&agrave;nh vi tự giới thiệu bản th&acirc;n để giảm gi&aacute; b&aacute;n, ph&aacute;t hiện sẽ kh&oacute;a t&agrave;i khoản v&agrave; kh&ocirc;ng duyệt r&uacute;t tiền.</span></span></li>\r\n</ul>\r\n'),(85,'minrut_ref','10000'),(86,'listbank_ref','VCB\r\nMBBANK\r\nACB\r\nBIDV'),(87,'status_ref','1'),(88,'prefix_autobank','h'),(89,'bank_min','1000'),(90,'bank_max','10000000'),(91,'bank_notice','<p><span style=\"color:#e74c3c\">Lưu &yacute;:<br />\r\n- Sau khi chuyển khoản xong, h&atilde;y chờ &quot;v&agrave;i ph&uacute;t&quot; hệ thống sẽ tự động xử l&yacute; giao dịch.<br />\r\n- Giao dịch chuyển sai &quot;Nội dung chuyển khoản&quot; sẽ kh&ocirc;ng được xử l&yacute; tự động. H&atilde;y li&ecirc;n hệ Fanpage để được hỗ trợ.</span></p>\r\n'),(92,'google_app_id','142912439624-pau717qep09ljne5ic324ih76n7rpvab.apps.googleusercontent.com'),(93,'google_app_secret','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'),(94,'telegram_status','1'),(95,'telegram_chat_id','5074592898'),(96,'telegram_token','5944439997:AAHw7yc6y6Li0O7g0jAs3LJmzYpPkYVManM'),(97,'noti_recharge','[{time}] <b>{username}</b> vừa nạp {amount} vào {method} thực nhận {price}.'),(98,'noti_action','[{time}] \r\n- <b>Username</b>: <code>{username}</code>\r\n- <b>Action</b>:  <code>{action}</code>\r\n- <b>IP</b>: <code>{ip}</code>'),(99,'card_notice','<p><span style=\"color:#e74c3c\"><strong>Lưu &yacute;: Theo quy định của nh&agrave; mạng, nạp sai mệnh gi&aacute; sẽ bị mất thẻ.</strong></span></p>\r\n'),(100,'card_ck','20'),(101,'faq','<p>hi</p>\r\n'),(102,'status_event','1'),(103,'balance','0'),(104,'max','50'),(105,'min','10'),(106,'width','500'),(107,'height','0'),(108,'img_event','/upload/theme/AXMZIC7.png'),(109,'noti_bootsting','[{time}] \r\n- <b>Username</b>: <code>{username}</code>\r\n- <b>Name</b>:  <code>{name}</code>\r\n- <b>UID</b>: <code>{input_user}</code>\r\n- <b>Password</b>: <code>{input_pass}</code>\r\n- <b>Info</b>: <code>{input_extra}</code>\r\n- <b>Note</b>: <code>{order_note}</code>\r\n- <b>Payment</b>: <code>{payment}</code>'),(110,'noti_withdraw','[{time}] \r\n- <b>Username</b>: <code>{username}</code>\r\n- <b>Unit</b>:  <code>{unit}</code>\r\n- <b>Note</b>: <code>{note}</code>\r\n- <b>IP</b>: <code>{ip}</code>'),(111,'time_support','24/7'),(112,'text_flash_sale','ACC NGON GIÁ HỜI'),(113,'status_banner','1'),(114,'youtube','V1fsBqjRAE4'),(115,'notice_purchasing','<p>Lưu &yacute; mua h&agrave;ng</p>\r\n'),(116,'background','/upload/theme/TXALVJYO7R.png');
/*!40000 ALTER TABLE `options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `name_package` text DEFAULT NULL,
  `unit` varchar(255) NOT NULL,
  `value` float NOT NULL DEFAULT 0,
  `input_user` text NOT NULL,
  `input_pass` text NOT NULL,
  `input_extra` varchar(500) NOT NULL,
  `payment` double NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `package_id` int(11) NOT NULL,
  `order_note` varchar(255) DEFAULT NULL,
  `admin_note` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `name_sub` varchar(255) NOT NULL,
  `input_user` text NOT NULL,
  `input_pass` text NOT NULL,
  `input_extra` varchar(500) NOT NULL,
  `payment` double NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `receiver` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `package_id` int(11) NOT NULL,
  `sub_id` int(11) NOT NULL,
  `order_note` varchar(255) DEFAULT NULL,
  `admin_note` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` (`id`, `code`, `name`, `name_sub`, `input_user`, `input_pass`, `input_extra`, `payment`, `user_id`, `username`, `receiver`, `status`, `package_id`, `sub_id`, `order_note`, `admin_note`, `created_at`, `updated_at`) VALUES (11,'D2T66d7426b7762b','Gói Cao Thủ','Garena Liên Quân Mobile','C28+TYiI62QhlPLKLT0wOdmhUtwJznjE8sQD/Y6P5q1tkIxRgBNDFehp7Kq2A7l63UCUHmNxxw+i\r\nNXfn6o2WDOoiwHOuR0okLAToenvGBrI1pWVBvacPVnXo7BSXa0GHZQmuTzdWsf6N25fD/1yWYHRC\r\nqPNiiVo89pf7HcEgtQNOhcwOkk5YHwLJQHfOs7rTHUEl2wwUH4hstOjPoCLnT0tjkIWD5+0lU36E\r\ne5AxZiQNOQOFZfM7rXm2/FwNvsTiOd/4r/CagogKsW9OrxSAxqyuri+czt2WK9s3zsDuEKto6pk0\r\nUd318UVAIaR1bWeBaC9kOPjhI+iawYNJUz+a4A==\r\n','DhAczjjxPb/sES/XhVmTNuSPpEgr88i3caB8Ezp0R1PxQEAyzoT6eYjqzxyt/0/6/aVp2GXI/S1N\r\nfdB4h+I3EpTPhDTBO3kMrLwmsNmL00VBJ5hSDraw6LhlH9x5Bm7rhGOBKYunZbUJrkeRu5XA9Sjp\r\nz2BTzXGWbrOA5pLZUthb7dmxDAxsIkrqDICqea+zmu4H7QZ1NwhXowSmIWkZvKRb1x6OnynI1LQz\r\nO9uo3TH5L680y71uoBjy7aL4oRcUwKiwPggDfeIRfCAfC3ulhVl04PkCKRBSTJzqHZO0e9dRV/+w\r\nq6NCGSGZDCLkGTjOGQIZb1m70WzvkgxV3K3zQw==\r\n','54353',100000,1,'chicken',NULL,'completed',7,4,'543543','','2024-09-04 00:07:55','2024-09-04 00:08:05'),(12,'GCS66da7688e9d4e','Gói Cao Thủ','Garena Liên Quân Mobile','TJ+wGMc9Ck5DjWN0TxaqUa3tm/rx1Zd3fw3NVGxa+XRky0fegEBqWV1uZ27UK8kW9u/2Ka0DqJpB\r\nvRJClcsUDHDbV5hlcc/S37GLGBI7Eary4EEJUc/zKQLaw+4k4PivxaLXNwhgNchD0MvAJBHdZFoY\r\n1vGvYKYTZAX13GV+DiCUsA4K5lAfmxstVO7X+e4m83rm7GtBO3Ov7BT6CL6AU6XKrh+NMF26SyGl\r\nHx9Y0R8ziSJkmmTGSzXn921SWtc1rl453KFjGEyCKZiH8A31JiFBFjfDmSqfrpxC8gwPQYE13SYJ\r\nZPVCu/mzQIsrrX+Zew6eX412EebsUczlv7e7Zw==\r\n','A9uWJ9aahtoF8z0IJMp6PHhwsoIt3SF+rgM0SKrVIJmcfi3oftdoh/eAintqmdg5ns7TG+4tHizx\r\nZeQSJob0Z6kyOh1p2+z+BRMATLoSxPN91TDrNTmPGktMumF9eRHRTJ7LF/F1QbZi67f1HL91vEpd\r\nYtzcVFvzcuxhKQQ4vKUmTJjArDAHtCdsB07QqIBdsnVG1u6qiOXDijZsO1FQCQ5yO8A750pnhQe4\r\nT6KK9eRF0st7tkWKll6eyFl9MyhdG6oM55doseynGWWwPcl4AFfBEneuPtj8gKMpZ7e3irjw9L+I\r\nvgxPME3cayvbH2Zo9IeFc405mRG1CJbwqWVeGA==\r\n','',100000,1,'chicken','chicken','pending',8,4,'','','2024-09-06 10:27:04','2024-09-06 10:28:09'),(13,'EJ767826e930f159','Gói Cao Thủ','Garena Liên Quân Mobile','GGquCYEIGE571QObOXtUNDya8gq1K5z4lA5F5T5jjTXe4x77EmmiANhVo5HVHn4/bO7M5/tb9UVH\r\nz0kdZ37VLD8w8eNq8szXwlEd7flijn1vQcPpZOME2baImgZdflZSiscc3Xs+nGjmu/I9ZTMU6g+Q\r\niPLPur64bbbLi7rkCt6Yg3idf9k9oLYL9NMpUx3DDGw7AQIYerNLMRCwXMNNCXiHr4B0hRZAgH8c\r\nVgbZzZB6iEXpkYEsRxnHHQvm7DuCzoZUTJYtzhSW1oeancbilfghBl0chCr7U+zAoHD7z/600cMD\r\nReAyt4oGE3JgoNHbvAeSJff3MwS3FRPlOG+wMw==\r\n','Alp91vbCzxFhyB03YQ7F087y46Wiy/RUWsJs+X9lFV1BEGW3AomTyxYBjXDuRytu/T8SfpNsfAaJ\r\nBlF30GodWByQ5Na56i1hnLWuGmfDqgCefkR4RmjZ5IC5ZDEd+gJrpU+SsM1vfpRTL3vWJtdmhp9O\r\n5mEJ0Y8dljLoHx9do5qvZebOjDCPtXWrhjpQVlLjC5i0O4Q0T40tOQMn9TW7hS9pbpZCejvjr8dA\r\nm80d2raiLJBIBeX/kI2r7s8H1tt6m3yPs5M2xznb13k6nit0Hqne+X84xpoj6ScnJCONPqcuZrBZ\r\nML4PrUTDT/IiFOnaQYYuNKMsdk59qRiN16RySQ==\r\n','dsa',100000,2,'chicken','chicken','completed',8,4,'','','2025-01-11 20:13:55','2025-01-11 20:13:55');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `package_boostings`
--

DROP TABLE IF EXISTS `package_boostings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `package_boostings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sub_id` int(11) NOT NULL DEFAULT 0,
  `stt` int(11) DEFAULT 1,
  `name` text DEFAULT NULL,
  `price` int(11) DEFAULT 0,
  `thele` text DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `package_boostings`
--

LOCK TABLES `package_boostings` WRITE;
/*!40000 ALTER TABLE `package_boostings` DISABLE KEYS */;
INSERT INTO `package_boostings` (`id`, `sub_id`, `stt`, `name`, `price`, `thele`, `status`, `created_at`) VALUES (8,4,1,'Gói Cao Thủ',100000,'PHA+b2tlbGEgbiZlZ3JhdmU7PC9wPg0K',1,'2024-09-04 00:20:58'),(9,4,2,'Gói Tinh Anh',100000,'PHA+Z2kmYWFjdXRlOyBy4bq7IGRvbmUgdHJvbmcgMmg8L3A+DQo=',1,'2024-09-04 00:32:23');
/*!40000 ALTER TABLE `package_boostings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `post_category`
--

DROP TABLE IF EXISTS `post_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `post_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text DEFAULT NULL,
  `slug` text NOT NULL,
  `content` longtext NOT NULL,
  `icon` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `post_category`
--

LOCK TABLES `post_category` WRITE;
/*!40000 ALTER TABLE `post_category` DISABLE KEYS */;
INSERT INTO `post_category` (`id`, `name`, `slug`, `content`, `icon`, `status`, `created_at`) VALUES (3,'Tin tức','tin-tuc','PHA+ZGVtbzwvcD4NCg==','/upload/blog/iconZHYK.png',1,'2024-05-27 11:25:34'),(4,'Hướng dẫn','huong-dan','PHA+ZGVtbzwvcD4NCg==','/upload/blog/iconKD3H.png',1,'2024-05-27 11:26:12');
/*!40000 ALTER TABLE `post_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `stt` int(11) NOT NULL DEFAULT 0,
  `category_id` int(11) NOT NULL DEFAULT 0,
  `title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `slug` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `view` int(11) NOT NULL DEFAULT 0,
  `footer` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` (`id`, `user_id`, `stt`, `category_id`, `title`, `image`, `slug`, `content`, `status`, `view`, `footer`, `created_at`) VALUES (6,4557,2,4,'Hướng dẫn cách tải và đăng ký tài khoản tft mobile','/upload/blog/blog6A2Q.png','huong-dan-cach-tai-va-dang-ky-tai-khoan-tft-mobile','PGgxPjxzdHJvbmc+SMaw4bubbmcgZOG6q24gYyZhYWN1dGU7Y2ggdOG6o2kgdiZhZ3JhdmU7IMSRxINuZyBrJnlhY3V0ZTsgdCZhZ3JhdmU7aSBraG/huqNuIHRmdCBtb2JpbGU8L3N0cm9uZz48L2gxPg0KDQo8cD4mbmJzcDsgQW5oIGVtIGPhu5luZyDEkeG7k25nIGdhbWUgdGjhu6cgxJFhbmcgaCZhZ3JhdmU7byBo4bupbmcgduG7m2kgxJDhuqV1IHRyxrDhu51uZyBjaCZhY2lyYztuIGwmeWFjdXRlOyBtJnVncmF2ZTthIDEwIHRoJmlncmF2ZTsgbeG7mXQgdHVpIG3hu6tuZyBraCZhYWN1dGU7YyDhuq1wIHThu5tpIHThuqFpIGFuaCBlbSBWaeG7h3QgTmFtLCDEkSZvYWN1dGU7IGNoJmlhY3V0ZTtuaCBsJmFncmF2ZTsgcGhpJmVjaXJjO24gYuG6o24gbW9iaWxlIGNoJmlhY3V0ZTtuaCB0aOG7qWMgY+G7p2EgdOG7sWEgZ2FtZSBuJmFncmF2ZTt5IMSRJmF0aWxkZTsgcmEgbeG6r3QgdiZhZ3JhdmU7IGxpJmVjaXJjO24ga+G6v3QgdHLhu7FjIHRp4bq/cCB24bubaSBwaGkmZWNpcmM7biBi4bqjbiBQQy4gxJAmYWNpcmM7eSBsJmFncmF2ZTsgY8ahIGjhu5lpIGMmb2FjdXRlOyAxIGtoJm9jaXJjO25nIDIgxJHhu4MgdHLhuqNpIG5naGnhu4dtIG5nYXkgdHImZWNpcmM7biBBbmRyb2lkIHYmYWdyYXZlOyBJT1MgbeG7mXQgYyZhYWN1dGU7Y2ggbmhhbmggY2gmb2FjdXRlO25nLiBCJmFncmF2ZTtpIHZp4bq/dCBoJm9jaXJjO20gbmF5LCBtJmlncmF2ZTtuaCBz4bq9IGjGsOG7m25nIGThuqtuIGFuaCBlbSZuYnNwOzxhIGhyZWY9Imh0dHBzOi8vc2hvcGFjYy52bi8iPjxzdHJvbmc+YyZhYWN1dGU7Y2ggdOG6o2kgdiZhZ3JhdmU7IMSRxINuZyBrJnlhY3V0ZTsgdCZhZ3JhdmU7aSBraG/huqNuIHRmdCBtb2JpbGUgxJHGoW4gZ2nhuqNuPC9zdHJvbmc+PC9hPiZuYnNwO3Ryb25nIHYmb2dyYXZlO25nIG3hu5l0IG7hu5F0IG5o4bqhYy4mbmJzcDs8L3A+DQoNCjxwPiZuYnNwOyZuYnNwO04mYWdyYXZlO28gaCZhdGlsZGU7eSBjJnVncmF2ZTtuZyDEkcSDbmcgayZ5YWN1dGU7IG5nYXkgZHRjbCBtb2JpbGUgxJHhu4MgdGhhbSBnaWEgc+G7sSBraeG7h24sIG5oJmFncmF2ZTsgcXUmYWdyYXZlOyB04bq3bmcgYyZ1Z3JhdmU7bmcgbmjhu69uZyDGsHUgxJEmYXRpbGRlO2kgxJHhurdjIGJp4buHdCB24bubaSBnaWFvIGRp4buHbiBj4bqldSBoJmlncmF2ZTtuaCB0aCZhY2lyYztuIHRoaeG7h24sIHQmaWFjdXRlO25oIG7Eg25nIHThu5FpIMawdSBobyZhYWN1dGU7IG5oJmVhY3V0ZTshPC9wPg0KDQo8cD48aW1nIGFsdD0iSMaw4bubbmcgZOG6q24gY8OhY2ggdOG6o2kgdsOgIMSRxINuZyBrw70gdMOgaSBraG/huqNuIHRmdCBtb2JpbGUiIHNyYz0iaHR0cHM6Ly9zdG9yYWdlLnNob3BhY2Mudm4vZmlsZXMvaW1hZ2VzL3VwbG9hZC0yMGIxNDE4Yi0wYTI0LTRhNGUtYmQ4NS0zOTRhMDUzZmU3ODUuanBlZyIgLz48L3A+DQoNCjxwPkjGsOG7m25nIGThuqtuIGMmYWFjdXRlO2NoIHThuqNpIHYmYWdyYXZlOyDEkcSDbmcgayZ5YWN1dGU7IHQmYWdyYXZlO2kga2hv4bqjbiB0ZnQgbW9iaWxlPC9wPg0KDQo8aDI+PHN0cm9uZz5IxrDhu5tuZyBk4bqrbiB04bqjaSB2JmFncmF2ZTsgYyZhZ3JhdmU7aSDEkeG6t3QgVEZUIE1vYmlsZTwvc3Ryb25nPjwvaDI+DQoNCjxwPiZuYnNwOyBOaCZhZ3JhdmU7IHBoJmFhY3V0ZTt0IGgmYWdyYXZlO25oIFJpb3QgxJEmYXRpbGRlOyBjaCZpYWN1dGU7bmggdGjhu6ljIHJhIG3huq90IGdhbWUgxJHhuqV1IHRyxrDhu51uZyBjaCZhY2lyYztuIGwmeWFjdXRlOyB0ZnQgcGhpJmVjaXJjO24gYuG6o24gbW9iaWxlIHThuqFpIFZp4buHdCBOYW0gdiZhZ3JhdmU7byBuZyZhZ3JhdmU7eSAyMi8xMS8yMDIzLiBOZ8aw4budaSBjaMahaSBjJm9hY3V0ZTsgdGjhu4MgdOG6o2kgZ2FtZSB0cuG7sWMgdGnhur9wIOG7nyBjJmFhY3V0ZTtjIGjhu4cgxJFp4buBdSBoJmFncmF2ZTtuaCBraCZhYWN1dGU7YyBuaGF1IG5oxrAgQW5kcm9pZCAodOG6o2kgdHJvbmcgQ0ggcGxheSksIElTTyAodOG6o2kgdHJvbmcgQXBwU3RvcmUpIG0mYWdyYXZlOyBraCZvY2lyYztuZyBj4bqnbiBwaOG6o2kgcXVhIGMmYWFjdXRlO2MgYiZlY2lyYztuIHRydW5nIGdpYW4gbiZhZ3JhdmU7byBu4buvYSwgduG7q2EgcGjhu6ljIHThuqFwIGzhuqFpIHThu5FuIHRo4budaSBnaWFuLiZuYnNwOzwvcD4NCg0KPHA+PHN0cm9uZz4qTmdheSBiJmFjaXJjO3kgZ2nhu50gbSZpZ3JhdmU7bmggc+G6vSBoxrDhu5tuZyBk4bqrbiBjJmFhY3V0ZTtjaCB04bqjaSBnYW1lIHRmdCBtb2JpbGUgdHImZWNpcmM7biBo4buHIMSRaeG7gXUgaCZhZ3JhdmU7bmggQW5kcm9pZDo8L3N0cm9uZz48L3A+DQoNCjxwPkLGsOG7m2MgMTogU+G7rSBk4bulbmcgxJFp4buHbiB0aG/huqFpIGMmb2FjdXRlOyBo4buHIMSRaeG7gXUgaCZhZ3JhdmU7bmggQW5kcm9pZCwgcuG7k2kgdiZhZ3JhdmU7byDhu6luZyBk4bulbmcgQ0ggcGxheSBob+G6t2MgdHJ1eSBj4bqtcCBuaGFuaCB2JmFncmF2ZTtvIGxpbmsgZMaw4bubaSDEkSZhY2lyYzt5LjwvcD4NCg0KPHA+PGEgaHJlZj0iaHR0cHM6Ly9wbGF5Lmdvb2dsZS5jb20vc3RvcmUvYXBwcy9kZXRhaWxzP2lkPWNvbS5yaW90Z2FtZXMubGVhZ3VlLnRlYW1maWdodHRhY3RpY3N2biZhbXA7aGw9dmkiPjxzdHJvbmc+Jm5ic3A7VOG6o2kgZ2FtZSB0ZnQgbW9iaWxlIHRyJmVjaXJjO24gQW5kcm9pZDwvc3Ryb25nPjwvYT48L3A+DQoNCjxwPkLGsOG7m2MgMjogTmjhuqVuIHYmYWdyYXZlO28gayZpYWN1dGU7bmggbCZ1YWN1dGU7cCB0JmlncmF2ZTttIGtp4bq/bSB04burIGtobyZhYWN1dGU7ICZxdW90O8SQ4bqldSB0csaw4budbmcgY2gmYWNpcmM7biBsJnlhY3V0ZTsgLSBURlQgTW9iaWxlJnF1b3Q7IHYmYWdyYXZlOyBjJmFncmF2ZTtpIMSR4bq3dCBnYW1lPC9wPg0KDQo8cD5CxrDhu5tjIDM6IEtoaSDEkSZhdGlsZGU7IHThuqNpIHhvbmcsIGFuaCBlbSBuaOG6pXAgdiZhZ3JhdmU7byBnYW1lIGR0Y2wgbW9iaWxlIMSR4buDIGNo4budIGPhuq1wIG5o4bqtcCBraG/huqNuIDMgxJHhur9uIDUgcGgmdWFjdXRlO3QsIHNhdSDEkSZvYWN1dGU7IHRp4bq/biBoJmFncmF2ZTtuaCDEkcSDbmcgbmjhuq1wIHYmYWdyYXZlO28gZ2FtZSB2JmFncmF2ZTsgY2jGoWkgbHUmb2NpcmM7bi48L3A+DQoNCjxwPjxpbWcgYWx0PSJIxrDhu5tuZyBk4bqrbiB04bqjaSBnYW1lIHRmdCDEkeG6pXUgdHLGsOG7nW5nIGNow6JuIGzDvSBtb2JpbGUiIHNyYz0iaHR0cHM6Ly9zdG9yYWdlLnNob3BhY2Mudm4vZmlsZXMvaW1hZ2VzL3VwbG9hZC0yM2Q3M2NmOC02OWJhLTQzMzAtYTkwMC1lZDU4Y2Y2ODY4NjAuanBlZyIgLz48L3A+DQoNCjxwPkjGsOG7m25nIGThuqtuIHThuqNpIGdhbWUgdGZ0IMSR4bqldSB0csaw4budbmcgY2gmYWNpcmM7biBsJnlhY3V0ZTsgbW9iaWxlPC9wPg0KDQo8cD48c3Ryb25nPiogSMaw4bubbmcgZOG6q24gYyZhYWN1dGU7Y2ggdOG6o2kgZ2FtZSB0ZnQgbW9iaWxlIHRyJmVjaXJjO24gaOG7hyDEkWnhu4F1IGgmYWdyYXZlO25oIElPUzwvc3Ryb25nPjwvcD4NCg0KPHA+Qsaw4bubYyAxOiBT4butIGThu6VuZyDEkWnhu4duIHRob+G6oWkgSXBob25lIGhv4bq3YyBJUGFkIHYmYWdyYXZlO28g4bupbmcgZOG7pW5nIEFwcCBTdG9yZSDEkeG7gyBjJmFncmF2ZTtpIMSR4bq3dCBnYW1lLCBhbmggZW0gYyZvYWN1dGU7IHRo4buDIGMmYWdyYXZlO2kgxJHhurd0IG5oYW5oIHThuqFpIGxpbmsgc2F1IMSRJmFjaXJjO3k8L3A+DQoNCjxwPjxhIGhyZWY9Imh0dHBzOi8vYXBwcy5hcHBsZS5jb20vdm4vYXBwLyVDNCU5MSVFMSVCQSVBNXUtdHIlQzYlQjAlRTElQkIlOURuZy1jaCVDMyVBMm4tbCVDMyVCRC9pZDY0NTE0NjM2NDMiPjxzdHJvbmc+VOG6o2kgZ2FtZSB0ZnQgbW9iaWxlIHRyJmVjaXJjO24gSU9TPC9zdHJvbmc+PC9hPjwvcD4NCg0KPHA+Qsaw4bubYyAyOiBWJmFncmF2ZTtvIHBo4bqnbiB0JmlncmF2ZTttIGtp4bq/bSBuaOG6pW4gdOG7qyBraG8mYWFjdXRlOyAmcXVvdDs8YSBocmVmPSJodHRwczovL3Nob3BhY2Mudm4vZGFuaC1tdWMvc2hvcC1hY2MtdGZ0LWdpYS1yZS1zaG9wLWFjYy1kdGNsLW1vYmlsZSI+PHN0cm9uZz7EkOG6pXUgdHLGsOG7nW5nIGNoJmFjaXJjO24gbCZ5YWN1dGU7IC0gVEZUIG1vYmlsZTwvc3Ryb25nPjwvYT4mbmJzcDt2JmFncmF2ZTsg4bqlbiB2JmFncmF2ZTtvICZxdW90O3ThuqNpIHbhu4EmcXVvdDsmbmJzcDs8L3A+DQoNCjxwPkLGsOG7m2MgMzogU2F1IGtoaSDEkSZhdGlsZGU7IHThuqNpIHhvbmcsIG3hu58g4bupbmcgZOG7pW5nIGdhbWUgZHRjbCBtb2JpbGUgxJHhu4MgY2jhu50gY+G6rXAgbmjhuq1wIHThuqdtIDMgcGgmdWFjdXRlO3QgbCZhZ3JhdmU7IGMmb2FjdXRlOyB0aOG7gyDEkcSDbmcgbmjhuq1wIHYmYWdyYXZlOyB0aGFtIGdpYSBjaMahaSBnYW1lIMSRxrDhu6NjIHLhu5NpLjwvcD4NCg0KPHA+Jm5ic3A7PC9wPg0KDQo8cD48aW1nIGFsdD0iSMaw4bubbmcgZOG6q24gY8OhY2ggdOG6o2kgdsOgIMSRxINuZyBrw70gdMOgaSBraG/huqNuIHRmdCBtb2JpbGUgdHLDqm4gaW9zIiBzcmM9Imh0dHBzOi8vc3RvcmFnZS5zaG9wYWNjLnZuL2ZpbGVzL2ltYWdlcy91cGxvYWQtNDljYzZkMDMtZGQ0OC00NGM3LTg0MmMtNWE4ZmE1MDM5ZjdjLmpwZWciIC8+PC9wPg0KDQo8cD5IxrDhu5tuZyBk4bqrbiBjJmFhY3V0ZTtjaCB04bqjaSB2JmFncmF2ZTsgxJHEg25nIGsmeWFjdXRlOyB0JmFncmF2ZTtpIGtob+G6o24gdGZ0IG1vYmlsZSB0ciZlY2lyYztuIGlvczwvcD4NCg0KPGgyPjxzdHJvbmc+QyZhYWN1dGU7Y2ggxJHEg25nIGsmeWFjdXRlOyB0JmFncmF2ZTtpIGtob+G6o24gdGZ0IG1vYmlsZTwvc3Ryb25nPjwvaDI+DQoNCjxwPiZuYnNwO05oaeG7gXUgYW5oIGVtIFQmYWNpcmM7biBiaW5oIGMmb2dyYXZlO24gYyZvYWN1dGU7IG5oaeG7gXUgYuG7oSBuZ+G7oSBraGkgYsaw4bubYyB2JmFncmF2ZTtvIHRo4bq/IGdp4bubaSBnYW1lIHRmdCBtb2JpbGUgdiZhZ3JhdmU7IGNoxrBhIGJp4bq/dCBjJmFhY3V0ZTtjaCDEkcSDbmcgayZ5YWN1dGU7IHQmYWdyYXZlO2kga2hv4bqjbiBSaW90IGNoxqFpIGdhbWUgdGgmaWdyYXZlOyBoJmF0aWxkZTt5IHhlbSBoxrDhu5tuZyBk4bqrbiBjaGkgdGnhur90Jm5ic3A7PGEgaHJlZj0iaHR0cHM6Ly9zaG9wYWNjLnZuLyI+PHN0cm9uZz5jJmFhY3V0ZTtjaCDEkcSDbmcgayZ5YWN1dGU7IHQmYWdyYXZlO2kga2hv4bqjbiB0ZnQgbW9iaWxlIMSR4bqldSB0csaw4budbmcgY2gmYWNpcmM7biBsJnlhY3V0ZTs8L3N0cm9uZz48L2E+Jm5ic3A7Y+G7p2EgY2gmdWFjdXRlO25nIHQmb2NpcmM7aSBuaCZlYWN1dGU7LjwvcD4NCg0KPHA+Qsaw4bubYyAxOiBN4bufIGto4bufaSDEkeG7mW5nIGdhbWUgxJDhuqV1IHRyxrDhu51uZyBjaCZhY2lyYztuIGwmeWFjdXRlOyB2JmFncmF2ZTsgY2jhu41uIHYmYWdyYXZlO28gcGjhuqduIGJp4buDdSB0xrDhu6NuZyBjJm9hY3V0ZTsgUmlvdCBBY2NvdW50IC0gdCZhZ3JhdmU7aSBraG/huqNuIFJpb3Q8L3A+DQoNCjxwPkLGsOG7m2MgMjombmJzcDsgVOG6oW8gbeG7mXQgdCZhZ3JhdmU7aSBraG/huqNuIFJpb3QgLSBDcmVhdGUgYSBSaW90IEFjY291bnQ8L3A+DQoNCjxwPkLGsOG7m2MgMzogTmjhuq1wIMSR4buLYSBjaOG7iSBtYWlsIGPhu6dhIGLhuqFuIOG7nyBt4bulYyBFbnRlciBFbWFpbCBIZXJlIHYmYWdyYXZlOyBuaOG6pXAgdiZhZ3JhdmU7byAmcXVvdDtTdGFydCZxdW90OzwvcD4NCg0KPHA+PGltZyBhbHQ9IsSQxINuZyBrw70gdMOgaSBraG/huqNuIHRmdCBtb2JpbGUiIHNyYz0iaHR0cHM6Ly9zdG9yYWdlLnNob3BhY2Mudm4vZmlsZXMvaW1hZ2VzL3VwbG9hZC1kZGIxNjMyZS01YWIwLTRjYTMtOTRmNi00MTFjYzE3YjgyMjguanBlZyIgLz48L3A+DQoNCjxwPsSQxINuZyBrJnlhY3V0ZTsgdCZhZ3JhdmU7aSBraG/huqNuIHRmdCBtb2JpbGU8L3A+DQoNCjxwPkLGsOG7m2MgNDogQ2jhu41uIHYmYWdyYXZlO28gbmcmYWdyYXZlO3kgdGgmYWFjdXRlO25nIG7Eg20gc2luaCBy4buTaSBuaOG6pXAgdiZhZ3JhdmU7byZxdW90O05leHQmcXVvdDs8L3A+DQoNCjxwPkLGsOG7m2MgNTogxJBp4buBdSB0aCZvY2lyYztuZyB0aW4gYyZhYWN1dGU7IG5oJmFjaXJjO24gxJHEg25nIGsmeWFjdXRlOyB0JmFncmF2ZTtpIGtob+G6o24gxJDhuqV1IHRyxrDhu51uZyBjaCZhY2lyYztuIGwmeWFjdXRlOyB0ZnQgbW9iaWxlIHYmYWdyYXZlO28gYyZhYWN1dGU7YyAmb2NpcmM7IGJhbyBn4buTbTombmJzcDs8L3A+DQoNCjxwPisgVXNlcm5hbWUgbCZhZ3JhdmU7IHQmZWNpcmM7biDEkcSDbmcgbmjhuq1wLCB0JmVjaXJjO24gdCZhZ3JhdmU7aSBraG/huqNuIGdhbWUgY+G7p2EgYuG6oW48L3A+DQoNCjxwPisgUGFzc3dvcmQgbCZhZ3JhdmU7IG3huq10IGto4bqpdSDEkcSDbmcgayZ5YWN1dGU7IHQmYWdyYXZlO2kga2hv4bqjbiB0ZnQgbW9iaWxlPC9wPg0KDQo8cD4rIENvbWZpcm0gcGFzc3dvcmQgbCZhZ3JhdmU7IHgmYWFjdXRlO2Mgbmjhuq1uIG3huq10IGto4bqpdSDEkcSDbmcgayZ5YWN1dGU7IHQmYWdyYXZlO2kga2hv4bqjbiBnYW1lIHbhu6thIG5o4bqtcC48L3A+DQoNCjxwPkLGsOG7m2MgNjogxJDhu5NuZyAmeWFjdXRlOyB24bubaSBjJmFhY3V0ZTtjIMSRaeG7gXUga2hv4bqjbiwgY2gmaWFjdXRlO25oIHMmYWFjdXRlO2NoIGThu4tjaCB24bulIGPhu6dhIG5oJmFncmF2ZTsgUmlvdCBnYW1lIHYmYWdyYXZlOyBuaOG6pXAgdiZhZ3JhdmU7byAmcXVvdDtuZXh0JnF1b3Q7LiBMJnVhY3V0ZTtjIG4mYWdyYXZlO3kgbiZvYWN1dGU7IHPhur0geHXhuqV0IGhp4buHbiBt4buZdCBjJmFhY3V0ZTtpIHRoJm9jaXJjO25nIGImYWFjdXRlO28geW91JiMzOTtyZSBBbGwgU2V0ICh04bqhbyB0JmFncmF2ZTtpIGtob+G6o24gdGgmYWdyYXZlO25oIGMmb2NpcmM7bmcpIGwmYWdyYXZlOyDEkSZhdGlsZGU7IGMmYWdyYXZlO2kgxJHhurd0IHhvbmcuIFYmYWdyYXZlOyBSaW90IGdhbWUgc+G6vSBn4butaSBjaG8gYW5oIGVtIG3hu5l0IGLhu6ljIHRoxrAgYyZvYWN1dGU7IHVzZXJuYW1lIHYmYWdyYXZlOyBwYXNzd3dvcmQgxJHhu4Mga2jhu59pIHThuqFvIHbhu4EgbWFpbC48L3A+DQoNCjxwPkLGsOG7m2MgNzogQW5oIGVtIGNo4buNbiB2JnVncmF2ZTtuZyBsJmF0aWxkZTtuaCB0aOG7lSBtdeG7kW4gY2jGoWk8L3A+DQoNCjxwPlYmYWdyYXZlOyBiJmFjaXJjO3kgZ2nhu50gYuG6oW4gYyZvYWN1dGU7IHRo4buDIGQmdWdyYXZlO25nIHQmYWdyYXZlO2kga2hv4bqjbiB0ZnQgbW9iaWxlIMSR4buDIHRoYW0gZ2lhIGNoxqFpIGdhbWUgbmdheSB2JmFncmF2ZTtvIGx1Jm9jaXJjO24gxJHhuqV5LjwvcD4NCg0KPHA+Jm5ic3A7TuG6v3UgdHJvbmcgdHLGsOG7nW5nIGjhu6NwIHF1JmVjaXJjO24gbeG6rXQga2jhuql1LCBi4bqhbiBjbGljayBuZ2F5IHYmYWdyYXZlO28gZm9yZ290IHBhc3N3b3JkIHYmYWdyYXZlOyBsJmFncmF2ZTttIHRoZW8gbmjhu69uZyBixrDhu5tjIHRoZW8gaMaw4bubbmcgZOG6q24gdHImZWNpcmM7biBtJmFncmF2ZTtuIGgmaWdyYXZlO25oIMSR4buDIMSRxrDhu6NjIHThuqFvIGzhuqFpIG3huq10IGto4bqpdSBt4bubaSBjaG8gxJHhuqV1IHRyxrDhu51uZyBjaCZhY2lyYztuIGwmeWFjdXRlOyB0ZnQgbW9iaWxlIGPhu6dhIGLhuqFuLjwvcD4NCg==',1,0,0,'2024-05-27 11:59:50'),(7,4557,1,4,'Hướng Dẫn Cách Đăng Nhập Play Together Đơn Giản','/upload/blog/blogSTK6.png','huong-dan-cach-dang-nhap-play-together-don-gian','PGgxPjxzdHJvbmc+SMaw4bubbmcgROG6q24gQyZhYWN1dGU7Y2ggxJDEg25nIE5o4bqtcCBQbGF5IFRvZ2V0aGVyIMSQxqFuIEdp4bqjbjwvc3Ryb25nPjwvaDE+DQoNCjxwPjxlbT5DJnVncmF2ZTtuZyB0JmlncmF2ZTttIGhp4buDdSB04buxYSBnYW1lIFBsYXkgdG9nZXRoZXIgdiZhZ3JhdmU7Jm5ic3A7PC9lbT48YSBocmVmPSJodHRwczovL3Nob3BhY2Mudm4vIj48ZW0+PHN0cm9uZz5jJmFhY3V0ZTtjaCDEkcSDbmcgbmjhuq1wIFBsYXkgdG9nZXRoZXI8L3N0cm9uZz48L2VtPjwvYT48ZW0+Jm5ic3A7bmdheSB0cm9uZyBiJmFncmF2ZTtpIHZp4bq/dCBkxrDhu5tpIMSRJmFjaXJjO3kgbmgmZWFjdXRlOyEmbmJzcDs8L2VtPlRyb25nIHRo4budaSBnaWFuIGdpJmF0aWxkZTtuIGMmYWFjdXRlO2NoIHgmYXRpbGRlOyBo4buZaSBuaMawIGhp4buHbiBuYXkgdGgmaWdyYXZlOyBuaHUgY+G6p3UgdHLhuqNpIG5naGnhu4dtIGdhbWUgb25saW5lIGMmYWdyYXZlO25nIHTEg25nIG3huqFuaC4gUXVhIGto4bqjbyBzJmFhY3V0ZTt0IHYmYWdyYXZlOyB0aOG7kW5nIGsmZWNpcmM7LCBjaCZ1YWN1dGU7bmcgdCZvY2lyYztpIG5o4bqtbiB0aOG6pXkgUGxheSB0b2dldGhlciBsJmFncmF2ZTsgdOG7sWEgZ2FtZSDEkcaw4bujYyBhbmggZW0gdCZpZ3JhdmU7bSBraeG6v20ga2gmYWFjdXRlOyBuaGnhu4F1IHRyb25nIHRo4budaSBnaWFuIGfhuqduIMSRJmFjaXJjO3kuIFbhuq15IGLhuqFuIG114buRbiBiaeG6v3QgZ2FtZSBQbGF5IHRvZ2V0aGVyIGwmYWdyYXZlOyBnJmlncmF2ZTsgdiZhZ3JhdmU7Jm5ic3A7PHN0cm9uZz5jJmFhY3V0ZTtjaCDEkcSDbmcgbmjhuq1wIFBsYXkgdG9nZXRoZXI8L3N0cm9uZz4mbmJzcDtuaMawIHRo4bq/IG4mYWdyYXZlO28gdGgmaWdyYXZlOyBoJmF0aWxkZTt5IHRoZW8gZCZvdGlsZGU7aSBuZ2F5IGImYWdyYXZlO2kgdmnhur90IGTGsOG7m2kgxJEmYWNpcmM7eSBuaCZlYWN1dGU7ITwvcD4NCg0KPHA+PGltZyBhbHQ9IsSRxINuZyBuaOG6rXAgcGxheSB0b2dldGhlciIgc3JjPSJodHRwczovL3N0b3JhZ2Uuc2hvcGFjYy52bi9maWxlcy9pbWFnZXMvdXBsb2FkLTAzZjhjM2YwLTRiNzMtNDBjNC1hODZlLWU3MmEwYWU5NDI0ZS5qcGVnIiAvPjwvcD4NCg0KPGgyPjxzdHJvbmc+R0FNRSBQTEFZIFRPR0VUSEVSIFYmQWdyYXZlOyBOSOG7rk5HIMSQSeG7glUgQuG6oE4gQ0jGr0EgQknhur5UPC9zdHJvbmc+PC9oMj4NCg0KPGgzPjxzdHJvbmc+R2FtZSBQbGF5IHRvZ2V0aGVyIC0g4bupbmcgZOG7pW5nIGdhbWUgSE9UIDIwMjE8L3N0cm9uZz48L2gzPg0KDQo8cD5QbGF5IFRvZ2V0aGVyIGwmYWdyYXZlOyB04buxYSBnYW1lIG9ubGluZSDEkWFuZyB0aHUgaCZ1YWN1dGU7dCBy4bqldCBuaGnhu4F1IGFuaCBlbSBnYW1lIFZp4buHdCBi4bufaSDEkeG7mSBo4bqlcCBk4bqrbiBj4bunYSBuJm9hY3V0ZTsgbWFuZyBs4bqhaS4gVGhhbSBnaWEgUGxheSBUb2dldGhlciwgYW5oIGVtIG5oxrAgYsaw4bubYyB2JmFncmF2ZTtvIG3hu5l0IHRo4bq/IGdp4bubaSBtJmFncmF2ZTsgdOG6oWkgxJEmb2FjdXRlOyBjJm9hY3V0ZTsgdGjhu4MgdGhhbSBnaWEgdiZhZ3JhdmU7byBuaGnhu4F1IGhv4bqhdCDEkeG7mW5nIG5oxrAgdHJvbmcgY3Xhu5ljIHPhu5FuZyB0aOG6rXQgY+G7p2EgbSZpZ3JhdmU7bmggbmjGsDogxJFpIGdpYW8gcGl6emEsIHRo4buxYyBoaeG7h24gYyZhYWN1dGU7YyBuaGnhu4dtIHbhu6UgaCZhZ3JhdmU7bmcgbmcmYWdyYXZlO3ksIG5oaeG7h20gduG7pSBuaOG6rW4gdOG7qyBjJmFhY3V0ZTtjIE5QQyB2JmFncmF2ZTsgdOG7qyBuaOG7r25nIGhv4bqhdCDEkeG7mW5nIGtoJmFhY3V0ZTtjIG5oxrAgYyZhY2lyYzt1IGMmYWFjdXRlOywgdCZhYWN1dGU7aSBjaOG6vy4uLsSR4buDIGtp4bq/bSB0aeG7gW4gc2FvIHYmYWdyYXZlOyDEkSZhYWN1dGU7IHF1JnlhY3V0ZTsgdHJvbmcgZ2FtZS4uLiZuYnNwOzwvcD4NCg0KPHA+Jm5ic3A7PC9wPg0KDQo8cD48ZW0+R2FtZSBQbGF5IHRvZ2V0aGVyIC0g4bupbmcgZOG7pW5nIGdhbWUgSE9UIDIwMjE8L2VtPjwvcD4NCg0KPHA+VG8mYWdyYXZlO24gYuG7mSBob+G6oXQgxJHhu5luZyBuJmFncmF2ZTt5IMSR4buBdSBtaeG7hW4gcGgmaWFjdXRlOywgdiZhZ3JhdmU7IGFuaCBlbSBjJm9ncmF2ZTtuIGMmb2FjdXRlOyB0aOG7gyBuaOG6rW4gxJHGsOG7o2MgcXUmYWdyYXZlOyB0cm9uZyBsJnVhY3V0ZTtjIHRoYW0gZ2lhIGNoxqFpIGdhbWUgUGxheSBUb2dldGhlci48L3A+DQoNCjxwPkNoJnVhY3V0ZTtuZyB0Jm9jaXJjO2kgxJHhuqNtIGLhuqNvIHLhurFuZywga2hpIHRoYW0gZ2lhIHYmYWdyYXZlO28gdGjhur8gZ2nhu5tpIGPhu6dhIFBsYXkgVG9nZXRoZXIsIGFuaCBlbSBz4bq9IMSRxrDhu6NjIHPhu5FuZyDhu58gbeG7mXQgbsahaSBuZ+G6rXAgdHImYWdyYXZlO24gbmnhu4FtIHZ1aS4gVOG6oWkgxJEmYWNpcmM7eSwgbeG7jWkgbmfGsOG7nWkgxJHhu4F1IHRoJmFjaXJjO24gdGhp4buHbiB2JmFncmF2ZTsgZ2kmdWFjdXRlO3AgxJHhu6EgbOG6q24gbmhhdSDEkeG7gyB0aOG7sWMgaGnhu4duIGMmYWFjdXRlO2Mgbmhp4buHbSB24bulLiBTYXUga2hpIGhvJmFncmF2ZTtuIHRoJmFncmF2ZTtuaCwgYW5oIGVtIHPhur0gbmjhuq1uIHbhu4EgxJHGsOG7o2MgdGjGsOG7n25nIHRp4buBbiB2JmFncmF2ZTsgcXUmYWdyYXZlOy4gQuG6oW4gYyZhZ3JhdmU7bmcgaG8mYWdyYXZlO24gdGgmYWdyYXZlO25oIG5oaeG7gXUgbmhp4buHbSB24bulIHRoJmlncmF2ZTsgcGjhuqduIHRoxrDhu59uZyBuaOG6rW4gxJHGsOG7o2MgYyZhZ3JhdmU7bmcgYyZvYWN1dGU7IGdpJmFhY3V0ZTsgdHLhu4suIE5nbyZhZ3JhdmU7aSByYSwgbmgmYWdyYXZlOyBwaCZhYWN1dGU7dCBoJmFncmF2ZTtuaCBjJm9ncmF2ZTtuIGjhu5cgdHLhu6MgY2jhur8gxJHhu5kgeGVtIHZpZGVvIMSR4buDIGhvJmFncmF2ZTtuIHRoJmFncmF2ZTtuaCBuZ2F5IG5oaeG7h20gduG7pSBob+G6t2MgeDIsIHgzIHRp4buBbiB0aMaw4bufbmcuIFYmYWdyYXZlOyDEkSZhY2lyYzt5IGwmYWdyYXZlOyBjxqEgaOG7mWkgZ2kmdWFjdXRlO3AgYW5oIGVtIGtp4bq/bSB0aOG6rXQgbmhp4buBdSB0aeG7gW4gdGjGsOG7n25nIHRyb25nIFBsYXkgVG9nZXRoZXIuPC9wPg0KDQo8aDM+PHN0cm9uZz5IxrDhu5tuZyBk4bqrbiBjaMahaSBQbGF5IFRvZ2V0aGVyPC9zdHJvbmc+Jm5ic3A7PHN0cm9uZz524bubaSBi4bqhbiBiJmVncmF2ZTs8L3N0cm9uZz48L2gzPg0KDQo8cD48ZW0+PHN0cm9uZz5CxrDhu5tjIDE8L3N0cm9uZz46IEFuaCBlbSBwaOG6o2kga+G6v3QgYuG6oW4gduG7m2kgYuG6oW4gYiZlZ3JhdmU7IHRyxrDhu5tjIHYmYWdyYXZlOyBjaOG7iSBjJm9hY3V0ZTsgdGjhu4MgY2jGoWkgduG7m2kgYuG6oW4gYiZlZ3JhdmU7IMSRYW5nIG9ubGluZSB0ciZlY2lyYztuIFBsYXkgVG9nZXRoZXIuPC9lbT48L3A+DQoNCjxwPjxlbT48c3Ryb25nPkLGsOG7m2MgMjwvc3Ryb25nPjombmJzcDsgQW5oIGVtIGgmYXRpbGRlO3kgbmjhuqVuIHYmYWdyYXZlO28gYmnhu4N1IHTGsOG7o25nIGgmaWdyYXZlO25oIMSRaeG7h24gdGhv4bqhaSDhu58gZyZvYWN1dGU7YyBwaOG6o2kgbSZhZ3JhdmU7biBoJmlncmF2ZTtuaC48L2VtPjwvcD4NCg0KPHA+Jm5ic3A7PC9wPg0KDQo8cD4mbmJzcDs8L3A+DQoNCjxwPjxlbT48c3Ryb25nPkLGsOG7m2MgMzombmJzcDs8L3N0cm9uZz5BbmggZW0gdGnhur9uIGgmYWdyYXZlO25oIGNo4buNbiBi4bqhbiBiJmVncmF2ZTsgbSZhZ3JhdmU7IGFuaCBlbSBtdeG7kW4gY2jGoWkgYyZ1Z3JhdmU7bmcgKE7hur91IGNoxrBhIGMmb2FjdXRlOyBi4bqhbiBiJmVncmF2ZTssIGFuaCBlbSBjJm9hY3V0ZTsgdGjhu4MgZ+G7rWkgeSZlY2lyYzt1IGPhuqd1IGvhur90IGLhuqFuIHThuqFpIG3hu6VjJm5ic3A7PHN0cm9uZz5OZ8aw4budaSBjaMahaSBn4bqnbiDEkSZhY2lyYzt5PC9zdHJvbmc+Jm5ic3A7diZhZ3JhdmU7IGNo4budIG5nxrDhu51pIGNoxqFpIGtoJmFhY3V0ZTtjIG5o4bqlbiZuYnNwOzxzdHJvbmc+WCZhYWN1dGU7YyBuaOG6rW48L3N0cm9uZz4mbmJzcDtsJmFncmF2ZTsgxJHGsOG7o2MgbmhhKS48L2VtPjwvcD4NCg0KPHA+Jm5ic3A7PC9wPg0KDQo8cD48ZW0+PHN0cm9uZz4mbmJzcDsgJm5ic3A7ICZuYnNwOyAmbmJzcDsgJm5ic3A7IELGsOG7m2MgNDo8L3N0cm9uZz4mbmJzcDtUaeG6v3AgdOG7pWMgY2jhu41uIHYmYWdyYXZlO28gbeG7pWMmbmJzcDs8c3Ryb25nPkLhuqFuIGImZWdyYXZlOzwvc3Ryb25nPiZuYnNwO8SR4buDIHhlbSBkYW5oIHMmYWFjdXRlO2NoIGLhuqFuIGImZWdyYXZlOyBj4bunYSBi4bqhbi48L2VtPjwvcD4NCg0KPHA+Jm5ic3A7PC9wPg0KDQo8cD48ZW0+PHN0cm9uZz5CxrDhu5tjIDU8L3N0cm9uZz46IEFuaCBlbSBoJmF0aWxkZTt5IG5o4bqlbiZuYnNwOzxzdHJvbmc+R+G7jWkmbmJzcDs8L3N0cm9uZz7EkeG6v24gbmfGsOG7nWkgYuG6oW4gbXXhu5FuLCDEkeG7gyBt4budaSBuaGFuaCBo4buNIHF1YSB24buLIHRyJmlhY3V0ZTsgYuG6oW4gxJFhbmcgxJHhu6luZy4gSG/hurdjIG5o4bqlbiB2JmFncmF2ZTtvJm5ic3A7PHN0cm9uZz5UaGVvIGQmb3RpbGRlO2k8L3N0cm9uZz4mbmJzcDvEkeG7gyBkaSBjaHV54buDbiBuaGFuaCDEkeG6v24gduG7iyB0ciZpYWN1dGU7IGLhuqFuIGImZWdyYXZlOyBi4bqhbiDEkWFuZyDEkeG7qW5nLjwvZW0+PC9wPg0KDQo8cD4mbmJzcDs8L3A+DQoNCjxwPjxlbT48c3Ryb25nPkLGsOG7m2MgNjwvc3Ryb25nPjogVGgmb2NpcmM7bmcgYiZhYWN1dGU7byBi4bqhbiBn4buNaSBi4bqhbiBiJmVncmF2ZTsgxJHhur9uIHRoJmFncmF2ZTtuaCBjJm9jaXJjO25nLjwvZW0+PC9wPg0KDQo8cD4mbmJzcDs8L3A+DQoNCjxwPjxlbT5LaGkgYW5oIGVtIG5o4bqlbiB2JmFncmF2ZTtvJm5ic3A7PHN0cm9uZz5UaGVvIGQmb3RpbGRlO2k8L3N0cm9uZz4sIGjhu4cgdGjhu5FuZyBn4butaSBjJmFjaXJjO3UgdGgmb2NpcmM7bmcgYiZhYWN1dGU7byDEkeG7i2EgxJFp4buDbSBi4bqhbiBiJmVncmF2ZTsgY+G7p2EgYW5oIGVtIMSRYW5nIMSR4bupbmcsIHNhdSDEkSZvYWN1dGU7IGNo4buJIGPhuqduIG5o4bqlbiZuYnNwOzxzdHJvbmc+T0s8L3N0cm9uZz4mbmJzcDvEkeG7gyB4JmFhY3V0ZTtjIG5o4bqtbiDEkeG6v24gY2jhu5cgYuG6oW4gYiZlZ3JhdmU7LjwvZW0+PC9wPg0KDQo8cD4mbmJzcDs8L3A+DQoNCjxoMz48c3Ryb25nPkjGr+G7mk5HIEThuqpOIEMmQWFjdXRlO0NIIMSQxIJORyBOSOG6rFAgUExBWSBUT0dFVEhFUiDEkMagTiBHSeG6ok4gVFImRWNpcmM7TiDEkEnhu4ZOIFRIT+G6oEk8L3N0cm9uZz48L2gzPg0KDQo8cD7EkOG7gyZuYnNwOzxhIGhyZWY9Imh0dHBzOi8vc2hvcGFjYy52bi9kYW5oLW11Yy9zaG9wLWFjYy1wbGF5LXRvZ2V0aGVyLWdpYS1yZSI+PHN0cm9uZz7EkcSDbmcgbmjhuq1wIGFjYyBQbGF5IHRvZ2V0aGVyPC9zdHJvbmc+PC9hPiZuYnNwO2FuaCBlbSB0aOG7sWMgaGnhu4duIGMmYWFjdXRlO2MgYsaw4bubYyBzYXU6Jm5ic3A7PC9wPg0KDQo8cD48ZW0+PHN0cm9uZz5CxrDhu5tjIDE6PC9zdHJvbmc+Jm5ic3A7QyZhZ3JhdmU7aSDEkeG6t3QgZ2FtZSBQYWx5IHRvZ2V0aGVyIHRyJmVjaXJjO24gxJBp4buHbiB0aG/huqFpLjwvZW0+PC9wPg0KDQo8cD48ZW0+PHN0cm9uZz5CxrDhu5tjIDI8L3N0cm9uZz46IFThuqFpIG0mYWdyYXZlO24gaCZpZ3JhdmU7bmgmbmJzcDs8c3Ryb25nPsSQxINuZyBuaOG6rXAmbmJzcDs8L3N0cm9uZz5nYW1lLCBoJmF0aWxkZTt5IMSRxINuZyBuaOG6rXAgYuG6sW5nIHQmYWdyYXZlO2kga2hv4bqjbiBHb29nbGUsIEZhY2Vib29rLCBob+G6t2Mg4bqlbiB2JmFncmF2ZTtvIG4mdWFjdXRlO3QmbmJzcDs8c3Ryb25nPsSQxINuZyBuaOG6rXAga2gmYWFjdXRlO2NoIHZp4bq/bmcgdGjEg208L3N0cm9uZz4mbmJzcDvEkeG7gyBjaMahaSBuZ2F5LjwvZW0+PC9wPg0K',1,0,0,'2024-05-27 12:01:22'),(15,4557,0,4,'Hướng Dẫn Cách Nạp Candy Sausage Man Giá Rẻ Siêu Tiện Lợi','/upload/blog/blog0ER9.png','huong-dan-cach-nap-candy-sausage-man-gia-re-sieu-tien-loi','PHA+PGVtPjxzdHJvbmc+U2F1c2FnZSBNYW48L3N0cm9uZz48L2VtPiZuYnNwO2wmYWdyYXZlOyB04buxYSBnYW1lIMSRYW5nIGwmYWdyYXZlO20gbcawYSwgbCZhZ3JhdmU7bSBnaSZvYWN1dGU7IHRyJmVjaXJjO24gdGjhu4sgdHLGsOG7nW5nIGdhbWUgb25saW5lIFZp4buHdC4gxJAmYWNpcmM7eSBsJmFncmF2ZTsgZ2FtZSBi4bqvbiBzJnVhY3V0ZTtuZyBzaW5oIHThu5NuIHRoZW8gcGhvbmcgYyZhYWN1dGU7Y2ggxJHhu5MgaOG7jWEgbCZhZ3JhdmU7IG5oJmFjaXJjO24gduG6rXQgaG/huqF0IGgmaWdyYXZlO25oIHYmYWdyYXZlOyB4JnVhY3V0ZTtjIHgmaWFjdXRlO2NoIGNoJmlhY3V0ZTtuaCBsJmFncmF2ZTsgbmgmYWNpcmM7biB24bqtdCBjaCZpYWN1dGU7bmguIELhuqFuIHBo4bqjaSBjaGnhur9uIMSR4bqldSDEkeG7gyB0cuG7nyB0aCZhZ3JhdmU7bmggbmfGsOG7nWkgY3Xhu5FpIGMmdWdyYXZlO25nIHPhu5FuZyBzJm9hY3V0ZTt0IHRyJmVjaXJjO24gYuG6o24gxJHhu5MuIEgmb2NpcmM7bSBuYXksIEFkIHPhur0gaMaw4bubbmcgZOG6q24gYW5oIGVtIGMmYWFjdXRlO2NoIHThuqNpIGdhbWUgU2F1c2FnZSBNYW4gdHImZWNpcmM7biDEkWnhu4duIHRob+G6oWkgdiZhZ3JhdmU7Jm5ic3A7YyZhYWN1dGU7Y2ggbuG6oXAgY2FuZHkgc2F1c2FnZSBtYW4gZ2kmYWFjdXRlOyBy4bq7Jm5ic3A7bmgmZWFjdXRlOyE8L3A+DQoNCjxwPkLhuqFuIGMmb2FjdXRlOyBkJmFhY3V0ZTttIGLhu48gcmEgNSBwaCZ1YWN1dGU7dCDEkeG7gyBraCZvY2lyYztuZyBuaOG7iT88L3A+DQoNCjxwPjxpbWcgYWx0PSJu4bqhcCBr4bq5byBzYXVzYWdlIG1hbiIgc3JjPSJodHRwczovL3N0b3JhZ2Uuc2hvcGFjYy52bi9maWxlcy9pbWFnZXMvdXBsb2FkLWE3OWQyNzFmLWU2N2YtNDY3My1hZGVlLWJkY2FkMTExNjBjNy5qcGVnIiAvPjwvcD4NCg0KPGgyPjxzdHJvbmc+U0FVU0FHRSBNQU4gViZBZ3JhdmU7IEMmQWFjdXRlO0NIIE7huqBQIENBTkRZIFNBVVNBR0UgTUFOIEdJJkFhY3V0ZTsgUuG6uiBTSSZFY2lyYztVIFRJ4buGTiBM4buiSTwvc3Ryb25nPjwvaDI+DQoNCjxoMz48c3Ryb25nPlNhdXNhZ2UgTWFuIC0g4bupbmcgZOG7pW5nIGdhbWUgxJFhbmcgSE9UIG5o4bqldDwvc3Ryb25nPjwvaDM+DQoNCjxwPlRyb25nIFRPUCBjJmFhY3V0ZTtjIOG7qW5nIGThu6VuZyBnYW1lIHNpbmggdOG7k24gaGnhu4duIG5heSwgYyZvYWN1dGU7IGzhur0gYW5oIGVtIMSRJmF0aWxkZTsgcXUmYWFjdXRlOyBxdWVuIHRodeG7mWMgduG7m2kgbOG7kWkgYuG6r24gcyZ1YWN1dGU7bmcgaCZhZ3JhdmU7bmggxJHhu5luZyBraW5oIMSRaeG7g24uIFbhuq15IGFuaCBlbSDEkSZhdGlsZGU7IHRo4butIG5o4bqtcCB2YWkgc2luaCB04buTbiB24bubaSBs4buRaSBjaMahaSBuZ+G7mSBuZ2jEqW5oLCDEkeG7mWMgxJEmYWFjdXRlO28gY+G7p2EgU2F1c2FnZSBNYW4gY2jGsGE/PC9wPg0KDQo8cD48ZW0+PHN0cm9uZz5TYXVzYWdlIE1hbjwvc3Ryb25nPjwvZW0+Jm5ic3A7bCZhZ3JhdmU7IOG7qW5nIGThu6VuZyB0ciZvZ3JhdmU7IGNoxqFpIMSRxrDhu6NjIHBoJmFhY3V0ZTt0IHRyaeG7g24gYuG7n2kgdOG6rXAgxJFvJmFncmF2ZTtuIGMmb2NpcmM7bmcgbmdo4buHIGzhu5tuIHRyJmVjaXJjO24gdGjhur8gZ2nhu5tpIFRFQ0hCSUdTIHbhu5tpIG5o4buvbmcga+G7syB24buNbmcgYyZvYWN1dGU7IHRo4buDIMSR4buZYyBjaGnhur9tIG7hu4FuIGMmb2NpcmM7bmcgbmdo4buHIMSRaeG7h24gdOG7rSB2JmFncmF2ZTsgdHLhu58gdGgmYWdyYXZlO25oIG3hu5l0IHRyb25nIHRyb25nIGMmYWFjdXRlO2MgZ2FtZSBi4bqvbiBzJnVhY3V0ZTtuZyDEkcaw4bujYyDGsHUgY2h14buZbmcgbmjhuqV0LjwvcD4NCg0KPHA+PGVtPlNhdXNhZ2UgTWFuIC0g4bupbmcgZOG7pW5nIGdhbWUgxJFhbmcgSE9UIG5o4bqldDwvZW0+PC9wPg0KDQo8cD7EkOG6t2MgYmnhu4d0LDxlbT48c3Ryb25nPiZuYnNwOzwvc3Ryb25nPjwvZW0+U2F1c2FnZSBNYW4gdHJvbmcgbCZhZ3JhdmU7bmcgZ2FtZSBWaeG7h3QgxJHGsOG7o2MgYW5oIGVtIGJp4bq/dCDEkeG6v24gbCZhZ3JhdmU7IHThu7FhIGdhbWUgc2luaCB04buTbiBi4bqvbiBzJnVhY3V0ZTtuZyB24bubaSBraeG7g3UgYyZhYWN1dGU7Y2ggxJHhu5MgaOG7jWEgxJFp4buDbiBoJmlncmF2ZTtuaCB24bubaSBoJmlncmF2ZTtuaCB0xrDhu6NuZyBuaCZhY2lyYztuIHbhuq10IG3hu5tpIGzhuqEuIEMmb2FjdXRlOyBs4bq9IHRobyZhYWN1dGU7bmcgbmgmaWdyYXZlO24gxJHhuqd1IHRpJmVjaXJjO24sIG5nxrDhu51pIGQmdWdyYXZlO25nIHPhur0g4bqlbiB0xrDhu6NuZyB24bubaSBt4buZdCBz4buRIMSR4bq3YyDEkWnhu4NtIG5oxrA6PC9wPg0KDQo8dWw+DQoJPGxpPlR1eeG6v24gbmgmYWNpcmM7biB24bqtdCBzaW5oIMSR4buZbmcsIMSRJmFhY3V0ZTtuZyB5JmVjaXJjO3UgdiZhZ3JhdmU7IHRpbmggbmdo4buLY2gsIMSRxrDhu6NjIHgmYWNpcmM7eSBk4buxbmcgdOG7qyBoJmlncmF2ZTtuaCB0xrDhu6NuZyBsJmFncmF2ZTsgbmjhu69uZyBjJmFjaXJjO3kgeCZ1YWN1dGU7YyB4JmlhY3V0ZTtjaCBjaOG7qSBraCZvY2lyYztuZyBwaOG6o2kgY29uIG5nxrDhu51pLiZuYnNwOzwvbGk+DQoJPGxpPlBo4bqnbiDEkeG7kyBo4buNYSDEkcaw4bujYyBsJmFncmF2ZTttIG1hbmcgcGhvbmcgYyZhYWN1dGU7Y2ggaG/huqF0IGgmaWdyYXZlO25oIG0mYWdyYXZlO3UsIG0mYWdyYXZlO3Ugc+G6r2MgcuG7sWMgcuG7oS4mbmJzcDs8L2xpPg0KCTxsaT5U4buxYSBnYW1lIGThu4UgZCZhZ3JhdmU7bmcgayZlYWN1dGU7byDEkcaw4bujYyBuaGnhu4F1IHPhu7EgY2gmdWFjdXRlOyAmeWFjdXRlOyBi4bufaSBoJmlncmF2ZTtuaCDhuqNuaCBnYW1lIGtoJmFhY3V0ZTsgZOG7hSB0aMawxqFuZy48L2xpPg0KCTxsaT5LaCZvY2lyYztuZyBjaOG7iSBsJmFncmF2ZTsgYyZhYWN1dGU7YyBhbmltZSBuZ8aw4budaSBtJmFncmF2ZTsgYyZvZ3JhdmU7biBsJmFncmF2ZTsgaCZpZ3JhdmU7bmgg4bqjbmggxJHhu5MgxINuLi4uPC9saT4NCjwvdWw+DQoNCjxwPjxlbT5UdXnhur9uIG5oJmFjaXJjO24gduG6rXQgc2luaCDEkeG7mW5nLCDEkSZhYWN1dGU7bmcgeSZlY2lyYzt1IHYmYWdyYXZlOyB0aW5oIG5naOG7i2NoPC9lbT48L3A+DQoNCjxoMz48c3Ryb25nPkMmYWFjdXRlO2NoIG7huqFwIGNhbmR5IHNhdXNhZ2UgbWFuIGdpJmFhY3V0ZTsgcuG6uyBzaSZlY2lyYzt1IHRp4buHbiBs4bujaTwvc3Ryb25nPjwvaDM+DQoNCjxwPjxlbT48c3Ryb25nPkLGsOG7m2MgMTo8L3N0cm9uZz4mbmJzcDtBbmggZW0gbmjhuq1wIGNoJmlhY3V0ZTtuaCB4JmFhY3V0ZTtjIElEIHQmYWdyYXZlO2kga2hv4bqjbiBTYXVzYWdlIE1hbiBj4bunYSBi4bqhbiDEkeG7gyBu4bqhcCB0aOG6uyBuaCZlYWN1dGU7ITwvZW0+PC9wPg0KDQo8cD48ZW0+PHN0cm9uZz5CxrDhu5tjIDI6Jm5ic3A7PC9zdHJvbmc+Q2jhu41uIGcmb2FjdXRlO2kgbuG6oXAgY2FuZHkgc2F1c2FnZSBtYW48L2VtPjwvcD4NCg0KPHA+PGVtPjxzdHJvbmc+Qsaw4bubYyAzOiZuYnNwOzwvc3Ryb25nPlRoYW5oIHRvJmFhY3V0ZTtuPC9lbT48L3A+DQoNCjxwPjxlbT4xOiBOaOG6rXAmbmJzcDs8c3Ryb25nPklEPC9zdHJvbmc+Jm5ic3A7dCZlY2lyYztuIG5nxrDhu51pIGQmdWdyYXZlO25nIGPhu6dhIFNhdXNhZ2UgTWFuIMSR4buDIHgmYWFjdXRlO2MgdGjhu7FjIG7huqFwIHRo4bq7PC9lbT48L3A+DQoNCjxwPjxlbT4yOiBOaOG6rXAgdGgmb2NpcmM7bmcgdGluIHRoYW5oIHRvJmFhY3V0ZTtuPC9lbT48L3A+DQoNCjx1bD4NCgk8bGk+PGVtPiZvY2lyYzsgSUQgLyBUJmFncmF2ZTtpIGtob+G6o246IEwmYWdyYXZlOyB0JmFncmF2ZTtpIGtob+G6o24gU2F1c2FnZSBNYW4gY+G7p2EgYuG6oW48L2VtPjwvbGk+DQoJPGxpPjxlbT4mb2NpcmM7IFPhu5Egc2VyaWFsOiBMJmFncmF2ZTsgZCZhdGlsZGU7eSBz4buRIHNlcmkgxJHGsOG7o2MgaW4gdHImZWNpcmM7biB0aOG6uyAoa2gmb2NpcmM7bmcgYmFvIGfhu5NtIGtob+G6o25nIHRy4buRbmcpPC9lbT48L2xpPg0KCTxsaT48ZW0+Jm9jaXJjOyBNJmF0aWxkZTsgdGjhurs6IEwmYWdyYXZlOyBkJmF0aWxkZTt5IHPhu5EgbeG6rXQgbSZhdGlsZGU7IGPhu6dhIHRo4bq7IMSRxrDhu6NjIGluIHRyJmVjaXJjO24gdGjhursgKGtoJm9jaXJjO25nIGJhbyBn4buTbSBraG/huqNuZyB0cuG7kW5nKTwvZW0+PC9saT4NCjwvdWw+DQoNCjxwPjxlbT4zOiBTYXUga2hpIMSRJmF0aWxkZTsgbmjhuq1wIHRoJm9jaXJjO25nIHRpbiDEkeG6p3kgxJHhu6csIG5o4bqlbiBuJnVhY3V0ZTt0Jm5ic3A7PHN0cm9uZz4mcXVvdDtUSEFOSCBUTyZBYWN1dGU7Tjwvc3Ryb25nPiZxdW90OyDhu58gYiZlY2lyYztuIGTGsOG7m2kgxJHhu4MgaOG7hyB0aOG7kW5nIHjhu60gbCZ5YWN1dGU7IGdpYW8gZOG7i2NoIHYmYWdyYXZlOyB0cuG6oyBDYW5keSB2JmFncmF2ZTtvIHQmYWdyYXZlO2kga2hv4bqjbiBj4bunYSBi4bqhbjwvZW0+PC9wPg0KDQo8cD48ZW0+PHN0cm9uZz5CxrDhu5tjIDQ8L3N0cm9uZz46IFF1JmFhY3V0ZTsgdHImaWdyYXZlO25oIHjhu60gbCZ5YWN1dGU7IGdpYW8gZOG7i2NoIGRp4buFbiByYSB04burIDUtMTAgZ2kmYWNpcmM7eSwgc2F1IMSRJm9hY3V0ZTsgYuG6oW4gYyZvYWN1dGU7IHRo4buDIG3hu58gZ2FtZSBTYXVzYWdlIE1hbiB2JmFncmF2ZTsga2nhu4NtIHRyYSBnJm9hY3V0ZTtpIENhbmR5IMSRJmF0aWxkZTsgbuG6oXAgaG/hurdjIHTGsMahbmcg4bupbmcuPC9lbT48L3A+DQo=',1,0,0,'2024-05-27 17:20:52'),(16,4557,-1,4,'Hướng Dẫn Cách Tải Sausage Man Trên Điện Thoại IOS, ANDROID','/upload/blog/blogHTY1.png','huong-dan-cach-tai-sausage-man-tren-dien-thoai-ios-android','PHA+U2F1c2FnZSBNYW4gbCZhZ3JhdmU7IG3hu5l0IHRyJm9ncmF2ZTsgY2jGoWkgc2luaCB04buTbiBoaeG7h24gxJFhbmcgxJHGsOG7o2MgcGgmYWFjdXRlO3QgaCZhZ3JhdmU7bmggbWnhu4VuIHBoJmlhY3V0ZTsg4bufIHLhuqV0IG5oaeG7gXUgcXXhu5FjIGdpYSwgYyZvYWN1dGU7IGLhuqNuIMSR4buTIGzhu5tuIHYmYWdyYXZlOyB04bqldCBj4bqjIGMmYWFjdXRlO2Mga2jhuql1IHMmdWFjdXRlO25nIMSR4buBdSBnaeG7kW5nIHRyb25nIFBVQkcgTW9iaWxlLiBIaeG7h24gbmF5LCBHYW1lIFNhdXNhZ2UgTWFuIMSRYW5nIHRodSBoJnVhY3V0ZTt0IHLhuqV0IG5oaeG7gXUgYW5oIGVtIGNoxqFpIGdhbWUgc2luaCB04buTbiBi4bufaSBuaGnhu4F1IMawdSDEkWnhu4NtIHYmYWdyYXZlOyBuaOG6pXQgbCZhZ3JhdmU7IHPhu7EgxJHhu5ljIMSRJmFhY3V0ZTtvIHbhu5tpIG5oJmFjaXJjO24gduG6rXQgeCZ1YWN1dGU7YyB4JmlhY3V0ZTtjaCwgY+G7sWMgdnVpIG5o4buZbi4gVHV5IG5oaSZlY2lyYztuIGFuaCBlbSBjJm9ncmF2ZTtuIHRo4bqvYyBt4bqvYyB24buBJm5ic3A7PGEgaHJlZj0iaHR0cHM6Ly9zaG9wYWNjLnZuLyI+PHN0cm9uZz5jJmFhY3V0ZTtjaCB04bqjaSBzYXVzYWdlIG1hbjwvc3Ryb25nPjwvYT4uJm5ic3A7VuG6rXkgaCZhdGlsZGU7eSBuaOG6pWMgbSZhYWN1dGU7eSBsJmVjaXJjO24gdiZhZ3JhdmU7IHQmaWdyYXZlO20gaGnhu4N1IG5nYXkgYiZhZ3JhdmU7aSB2aeG6v3QgYiZhZ3JhdmU7aSB2aeG6v3QgZMaw4bubaSDEkSZhY2lyYzt5IHRoJm9jaXJjO2kgbiZhZ3JhdmU7byE8L3A+DQoNCjxwPjxpbWcgYWx0PSJoxrDhu5tuZyBk4bqrbiB04bqjaSBzYXVzYWdlIG1hbiIgc3JjPSJodHRwczovL3N0b3JhZ2Uuc2hvcGFjYy52bi9maWxlcy9pbWFnZXMvdXBsb2FkLTAxOWU1NDZlLTllZDUtNDZkZC04MTBmLWJmMGRhNGUwMDgyNS5qcGVnIiAvPjwvcD4NCg0KPGgyPjxzdHJvbmc+R0FNRSBTSU5IIFThu5JOIELhuqJOIFgmVWFjdXRlO0MgWCZJYWN1dGU7Q0ggLSBTQVVTQUdFIE1BTiBTSSZFY2lyYztVIEhPVDwvc3Ryb25nPjwvaDI+DQoNCjxwPjxlbT48c3Ryb25nPlNhdXNhZ2UgTWFuPC9zdHJvbmc+PC9lbT4mbmJzcDtsJmFncmF2ZTsg4bupbmcgZOG7pW5nIHRyJm9ncmF2ZTsgY2jGoWkgxJHGsOG7o2MgcGgmYWFjdXRlO3QgdHJp4buDbiBi4bufaSB04bqtcCDEkW8mYWdyYXZlO24gYyZvY2lyYztuZyBuZ2jhu4cgbOG7m24gdHImZWNpcmM7biB0aOG6vyBnaeG7m2kgVEVDSEJJR1MgduG7m2kgbmjhu69uZyBr4buzIHbhu41uZyBjJm9hY3V0ZTsgdGjhu4MgxJHhu5ljIGNoaeG6v20gbuG7gW4gYyZvY2lyYztuZyBuZ2jhu4cgxJFp4buHbiB04butIHYmYWdyYXZlOyB0cuG7nyB0aCZhZ3JhdmU7bmggbeG7mXQgdHJvbmcgdHJvbmcgYyZhYWN1dGU7YyBnYW1lIGLhuq9uIHMmdWFjdXRlO25nIGN1dGUgxJHGsOG7o2MgxrB1IGNodeG7mW5nIG5o4bqldCB0byZhZ3JhdmU7biBj4bqndS48L3A+DQoNCjxwPjxlbT5HYW1lIHNpbmggdOG7k24gYuG6o24geCZ1YWN1dGU7YyB4JmlhY3V0ZTtjaCAtIHNhdXNhZ2UgbWFuIHNpJmVjaXJjO3UgaG90PC9lbT48L3A+DQoNCjxwPk5oxrAgxJEmYXRpbGRlOyBuJm9hY3V0ZTtpLCZuYnNwOzxlbT48c3Ryb25nPlNhdXNhZ2UgTWFuPC9zdHJvbmc+PC9lbT4mbmJzcDvEkcaw4bujYyBiaeG6v3QgxJHhur9uIGwmYWdyYXZlOyB04buxYSBnYW1lIHNpbmggdOG7k24gYuG6r24gcyZ1YWN1dGU7bmcgduG7m2kga2nhu4N1IGMmYWFjdXRlO2NoIMSR4buTIGjhu41hIMSRaeG7g24gaCZpZ3JhdmU7bmggduG7m2kgaCZpZ3JhdmU7bmggdMaw4bujbmcgbmgmYWNpcmM7biB24bqtdCBt4bubaSBs4bqhLiBDJm9hY3V0ZTsgbOG6vSB0aG8mYWFjdXRlO25nIG5oJmlncmF2ZTtuIMSR4bqndSB0aSZlY2lyYztuLCBuZ8aw4budaSBkJnVncmF2ZTtuZyBz4bq9IOG6pW4gdMaw4bujbmcgduG7m2kgbeG7mXQgc+G7kSDEkeG6t2MgxJFp4buDbSBuaMawOjwvcD4NCg0KPHVsPg0KCTxsaT5UdXnhur9uIG5oJmFjaXJjO24gduG6rXQgc2luaCDEkeG7mW5nLCDEkSZhYWN1dGU7bmcgeSZlY2lyYzt1IHYmYWdyYXZlOyB0aW5oIG5naOG7i2NoLjwvbGk+DQoJPGxpPkgmaWdyYXZlO25oIOG6o25oIGLhuq90IG3huq90LjwvbGk+DQoJPGxpPktoJm9jaXJjO25nIGNo4buJIGwmYWdyYXZlOyBjJmFhY3V0ZTtjIGFuaW1lIG5nxrDhu51pIG0mYWdyYXZlOyBjJm9ncmF2ZTtuIGwmYWdyYXZlOyBoJmlncmF2ZTtuaCDhuqNuaCDEkeG7kyDEg24uLi48L2xpPg0KPC91bD4NCg0KPHA+PHN0cm9uZz4mbmJzcDs8L3N0cm9uZz48L3A+DQoNCjxoMj48c3Ryb25nPkMmQWFjdXRlO0NIIFThuqJJIFNBVVNBR0UgTUFOIFRSJkVjaXJjO04gxJBJ4buGTiBUSE/huqBJIElPUywgQU5EUk9JRCZuYnNwOzwvc3Ryb25nPjwvaDI+DQoNCjxoMz48c3Ryb25nPkjGsOG7m25nIGThuqtuIHThuqNpIG1p4buFbiBwaCZpYWN1dGU7IFNhdXNhZ2UgTWFuIHRyJmVjaXJjO24gQW5kcm9pZDwvc3Ryb25nPjwvaDM+DQoNCjxwPkTGsOG7m2kgxJEmYWNpcmM7eSBsJmFncmF2ZTsgYyZhYWN1dGU7YyBixrDhu5tjJm5ic3A7dOG6o2kgU2F1c2FnZSBtYW4mbmJzcDvEkcahbiBnaeG6o24sIGNoaSB0aeG6v3QgbmjhuqV0PC9wPg0KDQo8cD48ZW0+PHN0cm9uZz5CxrDhu5tjIDE8L3N0cm9uZz46IE3hu58g4bupbmcgZOG7pW5nIFRhcFRhcCB2JmFncmF2ZTsgbmjhuqVuIHYmYWdyYXZlO28mbmJzcDt0aGFuaCB0JmlncmF2ZTttIGtp4bq/bS48L2VtPjwvcD4NCg0KPHA+PGVtPjxzdHJvbmc+Qsaw4bubYyAyPC9zdHJvbmc+OiBUJmlncmF2ZTttIGtp4bq/bSBnYW1lIHbhu5tpPHN0cm9uZz4mbmJzcDt04burIGtoJm9hY3V0ZTthICZxdW90O1NhdXNhZ2UgTWFuJnF1b3Q7PC9zdHJvbmc+LjwvZW0+PC9wPg0KDQo8cD48ZW0+PHN0cm9uZz5CxrDhu5tjIDM8L3N0cm9uZz46IE5o4bqlbiB2JmFncmF2ZTtvIG4mdWFjdXRlO3QmbmJzcDtEb3dubG9hZC48L2VtPjwvcD4NCg0KPHA+PGVtPjxzdHJvbmc+Qsaw4bubYyA0PC9zdHJvbmc+OiBDaOG7nSBxdSZhYWN1dGU7IHRyJmlncmF2ZTtuaCB04bqjaSBnYW1lLjwvZW0+PC9wPg0KDQo8cD48ZW0+UXUmYWFjdXRlOyB0ciZpZ3JhdmU7bmggdOG6o2kgxJFhbmcgZGnhu4VuIHJhPC9lbT48L3A+DQoNCjxwPjxlbT48c3Ryb25nPkLGsOG7m2MgNTwvc3Ryb25nPjogQ2jhuqF5IGcmb2FjdXRlO2kgY+G6rXAgbmjhuq10IGJhbiDEkeG6p3UuPC9lbT48L3A+DQoNCjxwPk5oxrAgduG6rXkgxJEmYWNpcmM7eSBsJmFncmF2ZTsgZ2lhbyBkaeG7h24gY2gmaWFjdXRlO25oIHRyb25nIGdhbWUgU2F1c2FnZSBNYW4gdHImZWNpcmM7biDEkWnhu4duIHRob+G6oWkuPC9wPg0KDQo8aDM+PHN0cm9uZz5IxrDhu5tuZyBk4bqrbiB04bqjaSBtaeG7hW4gcGgmaWFjdXRlOyBTYXVzYWdlIE1hbiB0ciZlY2lyYztuIElPUzwvc3Ryb25nPjwvaDM+DQoNCjxwPjxlbT48c3Ryb25nPkLGsOG7m2MgMTwvc3Ryb25nPjogxJDhuqd1IHRpJmVjaXJjO24gYuG6oW4gY+G6p24gY2h1eeG7g24gxJHhu5VpIG0mYXRpbGRlOyB2JnVncmF2ZTtuZyB0ciZlY2lyYztuIMSRaeG7h24gdGhv4bqhaSB0aCZhZ3JhdmU7bmggSW5kb25leGlhLCDhu58gZ2lhbyBkaeG7h24gQXBwIFN0b3JlIGLhuqFuIGNo4buNbiZuYnNwOzxzdHJvbmc+Ymnhu4N1IHTGsOG7o25nIHQmYWdyYXZlO2kga2hv4bqjbiDhu58gZyZvYWN1dGU7YyB0ciZlY2lyYztuIGImZWNpcmM7biBwaOG6o2k8L3N0cm9uZz4uPC9lbT48L3A+DQoNCjxwPjxlbT5CaeG7g3UgdMaw4bujbmcgbmfGsOG7nWkgZCZ1Z3JhdmU7bmc8L2VtPjwvcD4NCg0KPHA+PGVtPjxzdHJvbmc+Qsaw4bubYyAyOjwvc3Ryb25nPiZuYnNwO0No4buNbiB0aeG6v3AgdiZhZ3JhdmU7byZuYnNwO3QmZWNpcmM7biB0JmFncmF2ZTtpIGtob+G6o24uPC9lbT48L3A+DQoNCjxwPjxlbT5WJmFncmF2ZTtvIHQmYWdyYXZlO2kga2hv4bqjbjwvZW0+PC9wPg0KDQo8cD48ZW0+PHN0cm9uZz5CxrDhu5tjIDM8L3N0cm9uZz46IENo4buNbiZuYnNwOzxzdHJvbmc+UXXhu5FjIGdpYS9WJnVncmF2ZTtuZzwvc3Ryb25nPi48L2VtPjwvcD4NCg0KPHA+PGVtPkNo4buNbiBRdeG7kWMgZ2lhLyB2JnVncmF2ZTtuZzwvZW0+PC9wPg0KDQo8cD48ZW0+PHN0cm9uZz5CxrDhu5tjIDQ8L3N0cm9uZz46IENo4buNbiZuYnNwOzxzdHJvbmc+Q2hhbmdlIENvdW50cnkgb3IgUmVnaW9uPC9zdHJvbmc+Jm5ic3A7KFRoYXkgxJDhu5VpIFF14buRYyBHaWEgaG/hurdjIFYmdWdyYXZlO25nKS48L2VtPjwvcD4NCg0KPHA+PGVtPlRoYXkgxJHhu5VpIHF14buRYyBnaWE8L2VtPjwvcD4NCg0KPHA+PGVtPjxzdHJvbmc+Qsaw4bubYyA1PC9zdHJvbmc+OiDhu54gZ2FtZSBTYXVzYWdlIE1hbiB0ciZlY2lyYztuIGlPUyB0aCZpZ3JhdmU7IGLhuqFuJm5ic3A7PHN0cm9uZz5j4bqnbiBjaHV54buDbiBzYW5nIEluZG9uZXNpYTwvc3Ryb25nPi48L2VtPjwvcD4NCg0KPHA+PGVtPkNo4buNbiBxdeG7kWMgZ2lhPC9lbT48L3A+DQoNCjxwPjxlbT48c3Ryb25nPkLGsOG7m2MgNjwvc3Ryb25nPjogQ2jhu41uPHN0cm9uZz4mbmJzcDtBZ3JlZTwvc3Ryb25nPiZuYnNwOyjEkOG7k25nICZ5YWN1dGU7KS48L2VtPjwvcD4NCg0KPHA+PGVtPsSQ4buTbmcgJnlhY3V0ZTsgdGhheSDEkeG7lWk8L2VtPjwvcD4NCg0KPHA+PGVtPjxzdHJvbmc+Qsaw4bubYyA3PC9zdHJvbmc+OiDhu54gbSZhZ3JhdmU7biBoJmlncmF2ZTtuaCB0aeG6v3AgdGhlbyB0aCZpZ3JhdmU7IGLhuqFuIGNo4buNbiB0aSZlY2lyYztwIHThu6VjJm5ic3A7PHN0cm9uZz5BZ3JlZTwvc3Ryb25nPjwvZW0+PC9wPg0KDQo8cD48ZW0+VGnhur9wIHThu6VjIHRoYXkgxJHhu5VpPC9lbT48L3A+DQoNCjxwPjxlbT48c3Ryb25nPkLGsOG7m2MgODwvc3Ryb25nPjogVGnhur9wIHThu6VjIGwmYWdyYXZlOyDEkWnhu4FuIHRoJm9jaXJjO25nIHRpbiBiJmVjaXJjO24gZMaw4bubaSBzYXUgxJEmb2FjdXRlOyBuaOG6pW4mbmJzcDs8c3Ryb25nPk5leHQ8L3N0cm9uZz4uPC9lbT48L3A+DQoNCjxwPjxlbT7EkGnhu4FuIHRoJm9jaXJjO25nIHRpbiB2JmFncmF2ZTsgaG8mYWdyYXZlO24gdGgmYWdyYXZlO25oPC9lbT48L3A+DQoNCjxwPjxzdHJvbmc+Qsaw4bubYyA5PC9zdHJvbmc+OiBOaOG6pW48c3Ryb25nPiZuYnNwO1hvbmc8L3N0cm9uZz4uPC9wPg0KDQo8cD48ZW0+SG8mYWdyYXZlO24gdGgmYWdyYXZlO25oIHRoYXkgxJHhu5VpPC9lbT48L3A+DQoNCjxwPjxlbT48c3Ryb25nPkLGsOG7m2MgMTA8L3N0cm9uZz46IFRp4bq/cCB04bulYyZuYnNwOzxzdHJvbmc+diZhZ3JhdmU7byBBcHAgU3RvcmU8L3N0cm9uZz4mbmJzcDvEkeG7gyB04bqjaSBnYW1lLjwvZW0+PC9wPg0KDQo8cD48ZW0+ViZhZ3JhdmU7byBBcHAgU3RvcmU8L2VtPjwvcD4NCg0KPHA+PGVtPjxzdHJvbmc+Qsaw4bubYyAxMTwvc3Ryb25nPjogVHImZWNpcmM7biBnaWFvIGRp4buHbiBBcHAgU3RvcmUgYuG6oW4gbmjhuqVuIHYmYWdyYXZlO28mbmJzcDs8c3Ryb25nPlQmaWdyYXZlO20ga2nhur9tPC9zdHJvbmc+Jm5ic3A7diZhZ3JhdmU7Jm5ic3A7PHN0cm9uZz50JmlncmF2ZTttIGdhbWUgU2F1c2FnZSBNYW48L3N0cm9uZz4mbmJzcDtzYXUgxJEmb2FjdXRlOyBuaOG6pW4mbmJzcDs8c3Ryb25nPkdFVC48L3N0cm9uZz48L2VtPjwvcD4NCg0KPHA+PGVtPlQmaWdyYXZlO20ga2nhur9tIHYmYWdyYXZlOyBjJmFncmF2ZTtpIMSR4bq3dCBnYW1lPC9lbT48L3A+DQoNCjxwPjxlbT48c3Ryb25nPkLGsOG7m2MgMTI8L3N0cm9uZz46IFRp4bq/cCB04bulYyZuYnNwOzxzdHJvbmc+bmjhuqVuIG4mdWFjdXRlO3QgdOG6r3QgbeG7nyBtJmFncmF2ZTtuIGgmaWdyYXZlO25oIDIgbOG6p24gxJHhu4MgeCZhYWN1dGU7YyBuaOG6rW4gdOG6o2kgZ2FtZTwvc3Ryb25nPiZuYnNwO3RoZW8gaMaw4bubbmcgZOG6q24uPC9lbT48L3A+DQoNCjxwPjxlbT5YJmFhY3V0ZTtjIG5o4bqtbiBjJmFncmF2ZTtpIMSR4bq3dDwvZW0+PC9wPg0KDQo8cD48ZW0+PHN0cm9uZz5CxrDhu5tjIDEzPC9zdHJvbmc+OiBTYXUga2hpIHThuqNpIHRoJmFncmF2ZTtuaCBjJm9jaXJjO25nIGLhuqFuIGgmYXRpbGRlO3kgcXVheSBs4bqhaSBtJmFncmF2ZTtuIGgmaWdyYXZlO25oIGNoJmlhY3V0ZTtuaCBj4bunYSDEkWnhu4duIHRob+G6oWkgc2F1IMSRJm9hY3V0ZTsgbmjhuqVuIHYmYWdyYXZlO28gZ2FtZS48L2VtPjwvcD4NCg0KPHA+PGVtPlYmYWdyYXZlO28gZ2FtZTwvZW0+PC9wPg0KDQo8cD7EkCZhY2lyYzt5IGwmYWdyYXZlOyBnaWFvIGRp4buHbiBnYW1lIFNhdXNhZ2UgTWFuIHRyJmVjaXJjO24gaU9TLjwvcD4NCg==',1,0,0,'2024-05-27 17:23:04'),(17,2,0,3,'Về chúng tôi','/upload/blog/blog2CKQ.png','ve-chung-toi','PHA+Y2gmYWdyYXZlO288L3A+DQo=',1,0,1,'2024-10-26 09:09:41'),(18,2,0,3,'Chính sách bán hàng','/upload/blog/blog2E7P.png','chinh-sach-ban-hang','PHA+aGk8L3A+DQo=',1,0,1,'2024-10-26 09:12:53');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promotions`
--

DROP TABLE IF EXISTS `promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `promotions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `amount` int(11) NOT NULL DEFAULT 0,
  `discount` float NOT NULL DEFAULT 0,
  `create_date` datetime DEFAULT NULL,
  `update_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promotions`
--

LOCK TABLES `promotions` WRITE;
/*!40000 ALTER TABLE `promotions` DISABLE KEYS */;
/*!40000 ALTER TABLE `promotions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spin_quest_logs`
--

DROP TABLE IF EXISTS `spin_quest_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `spin_quest_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `unit` varchar(255) NOT NULL,
  `prize` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `content` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `username` varchar(255) NOT NULL,
  `is_fake_data` tinyint(1) NOT NULL DEFAULT 0,
  `spin_quest_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spin_quest_logs`
--

LOCK TABLES `spin_quest_logs` WRITE;
/*!40000 ALTER TABLE `spin_quest_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `spin_quest_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spin_quests`
--

DROP TABLE IF EXISTS `spin_quests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `spin_quests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `stt` int(11) NOT NULL DEFAULT 0,
  `type` varchar(255) NOT NULL DEFAULT 'custom',
  `prizes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `image` varchar(255) NOT NULL,
  `cover` varchar(255) NOT NULL,
  `play` varchar(255) NOT NULL,
  `descr` longtext DEFAULT NULL,
  `price` int(11) NOT NULL,
  `store_id` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `priority` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spin_quests`
--

LOCK TABLES `spin_quests` WRITE;
/*!40000 ALTER TABLE `spin_quests` DISABLE KEYS */;
INSERT INTO `spin_quests` (`id`, `name`, `stt`, `type`, `prizes`, `image`, `cover`, `play`, `descr`, `price`, `store_id`, `status`, `priority`, `created_at`, `updated_at`) VALUES (8,'LIÊN QUÂN',2,'custom','[{\"percent\":\"80\",\"value\":\"20\",\"min\":null,\"max\":null,\"random\":null},{\"percent\":\"30\",\"value\":\"99\",\"min\":null,\"max\":null,\"random\":null},{\"percent\":\"1\",\"value\":\"368\",\"min\":null,\"max\":null,\"random\":null},{\"percent\":\"1\",\"value\":\"688\",\"min\":null,\"max\":null,\"random\":null},{\"percent\":\"1\",\"value\":\"1000\",\"min\":null,\"max\":null,\"random\":null},{\"percent\":\"1\",\"value\":\"1500\",\"min\":null,\"max\":null,\"random\":null},{\"percent\":\"1\",\"value\":\"1800\",\"min\":null,\"max\":null,\"random\":null},{\"percent\":\"1\",\"value\":\"2999\",\"min\":null,\"max\":null,\"random\":null}]','/upload/spin/spinCK65.png','/upload/spin/spin4PNT.png','','<p style=\"text-align:center\"><strong>KHI BẠN C&Oacute; ĐỦ 10K BẠN SẼ ĐƯỢC 1 LƯỢT QUAY&nbsp;</strong></p>\r\n\r\n<p style=\"text-align:center\"><strong>BẠN SẼ C&Oacute; CƠ H&Ocirc;̣I NH&Acirc;̣N ĐƯỢC TỚI 2999 KIM CƯƠNG V&Agrave; NHIỀU PHẦN QU&Agrave; HẤP DẪN KH&Aacute;C</strong></p>\r\n\r\n<p style=\"text-align:center\"><strong>QUAY NGAY N&Agrave;O!!!</strong></p>\r\n',10000,NULL,1,0,'2024-06-29 11:02:06','2024-06-30 14:41:09'),(9,'VÒNG QUAY AK RỒNG XANH',1,'custom','[]','/upload/spin/spin05VJ.png','/upload/spin/spinUL9V.png','','',20000,NULL,1,0,'2024-06-29 14:14:32','2024-06-29 14:14:32');
/*!40000 ALTER TABLE `spin_quests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subboostings`
--

DROP TABLE IF EXISTS `subboostings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `subboostings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `stt` int(11) DEFAULT 1,
  `category` int(11) DEFAULT 0,
  `type_category` text DEFAULT NULL,
  `link` text DEFAULT NULL,
  `detail` longtext DEFAULT NULL,
  `fake` int(11) DEFAULT 0,
  `status` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subboostings`
--

LOCK TABLES `subboostings` WRITE;
/*!40000 ALTER TABLE `subboostings` DISABLE KEYS */;
INSERT INTO `subboostings` (`id`, `stt`, `category`, `type_category`, `link`, `detail`, `fake`, `status`) VALUES (4,1,2,'garena-lien-quan-mobile',NULL,'{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"Garena Li\\u00ean Qu\\u00e2n Mobile\",\"thumb\":\"upload\\/product\\/a882837565f5f70b9811d407895a7c2e.jpg\",\"thele\":\"<p>hidsdsdsa<\\/p>\"}',55,1),(5,2,2,'blox-fruits','543543','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"Blox Fruits\",\"thumb\":\"upload\\/product\\/e5ad71d1d29cce929d24a7f9aabd3eb1.png\",\"thele\":\"<p>Tr\\u01b0\\u1edbc khi thu\\u00ea b\\u1ea1n c\\u1ea7n th\\u1ef1c hi\\u1ec7n c\\u00e1c y\\u00eau c\\u1ea7u sau:<\\/p>\\r\\n\\r\\n<ol>\\r\\n\\t<li>T\\u1eaft verify b\\u1eb1ng c\\u00e1ch \\u0111\\u1ed5i email ng\\u1eabu nhi\\u00ean m\\u1edbi t\\u1ea1m th\\u1eddi nh\\u01b0ng kh\\u00f4ng verify.<\\/li>\\r\\n\\t<li>Trong qu\\u00e1 tr\\u00ecnh c\\u00e0y vui l\\u00f2ng kh\\u00f4ng v\\u00e0o acc, n\\u1ebfu ph\\u00e1t hi\\u1ec7n vi ph\\u1ea1m qu\\u00e1 3 l\\u1ea7n s\\u1ebd h\\u1ee7y \\u0111\\u01a1n v\\u00e0 kh\\u00f4ng ho\\u00e0n ti\\u1ec1n.<\\/li>\\r\\n<\\/ol>\"}',543,1);
/*!40000 ALTER TABLE `subboostings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subcategory`
--

DROP TABLE IF EXISTS `subcategory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `subcategory` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `stt` int(11) NOT NULL DEFAULT 1,
  `category` int(11) DEFAULT NULL,
  `type` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `type_category` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `detail` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `fake` int(11) NOT NULL DEFAULT 0,
  `status` int(11) DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subcategory`
--

LOCK TABLES `subcategory` WRITE;
/*!40000 ALTER TABLE `subcategory` DISABLE KEYS */;
INSERT INTO `subcategory` (`id`, `stt`, `category`, `type`, `type_category`, `detail`, `fake`, `status`) VALUES (41,5,1,'ACCOUNT','nick-lien-quan-tu-chon','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"NICK LI\\u00caN QU\\u00c2N T\\u1ef0 CH\\u1eccN\",\"thumb\":\"upload\\/product\\/efa8d44c35cfe47fbb09e914739315b0.gif\",\"tag\":\"\\/upload\\/tag\\/tagKMX1.png\",\"thele\":\"<p><a href=\\\\\\\"https:\\/\\/lienquan.garena.vn\\/\\\\\\\"><strong>Game Li\\u00ean Qu\\u00e2n Mobile<\\/strong><\\/a><strong>\\u00a0\\u0111\\u01b0\\u1ee3c ph\\u00e1t h\\u00e0nh b\\u1edfi\\u00a0<\\/strong><a href=\\\\\\\"https:\\/\\/www.garena.vn\\/\\\\\\\"><strong>GARENA<\\/strong><\\/a><strong>\\u00a0<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>\\u0110\\u1ed1i v\\u1edbi Acc TR\\u1eaeNG TH\\u00d4NG TIN<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>- B\\u1eaft bu\\u1ed9c ph\\u1ea3i \\u0111\\u1ed5i M\\u1eadt Kh\\u1ea9u sau khi giao d\\u1ecbch th\\u00e0nh c\\u00f4ng t\\u1ea1i WEB, B\\u00ean SHOP s\\u1ebd kh\\u00f4ng b\\u1ea3o h\\u00e0nh nh\\u1eefng Acc Tr\\u1eafng th\\u00f4ng tin<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>- SHOP ch\\u1ec9 b\\u1ea3o h\\u00e0nh Tr\\u01b0\\u1eddng H\\u1ee3p Acc B\\u1ecb C\\u1ea5m Do Tranh Ch\\u1ea5p ( tr\\u01b0\\u1eddng h\\u1ee3p acc b\\u1ecb kh\\u00f3a do s\\u1eed d\\u1ee5ng ph\\u1ea7n m\\u1ec1m th\\u1ee9 3, tool hack, mod skin\\u2026 shop kh\\u00f4ng h\\u1ed7 tr\\u1ee3 b\\u1ea3o h\\u00e0nh )<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>- Trong tr\\u01b0\\u1eddng h\\u1ee3p Acc c\\u00f3 li\\u00ean k\\u1ebft FB th\\u00ec b\\u00ean shop \\u0111\\u00e3 KH\\u00d3A FB c\\u0169 n\\u00ean ch\\u1ec9 ch\\u01a1i tr\\u00ean Acc Garena Shop cung c\\u1ea5p, Tr\\u01b0\\u1eddng h\\u1ee3p FB kh\\u00f3a SHOP ch\\u1ec9 b\\u1ea3o h\\u00e0nh 30 ng\\u00e0y, qu\\u00e1 30 ng\\u00e0y b\\u00ean SHOP kh\\u00f4ng h\\u1ed7 tr\\u1ee3 b\\u1ea3o h\\u00e0nh<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>\\u0110\\u1ed1i v\\u1edbi Acc C\\u00f3 S\\u1ed1 \\u0110i\\u1ec7n Tho\\u1ea1i<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>- Do c\\u01a1 ch\\u1ebf c\\u1ee7a Garena m\\u1ed7i t\\u00e0i kho\\u1ea3n Garena ch\\u1ec9 \\u0111\\u01b0\\u1ee3c thay \\u0111\\u1ed5i th\\u00f4ng tin m\\u1ed7i 30 ng\\u00e0y m\\u1ed9t l\\u1ea7n<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>- N\\u00ean nh\\u1eefng t\\u00e0i kho\\u1ea3n c\\u00f3 S\\u0110T \\u1edf shop ch\\u01b0a t\\u1edbi ng\\u00e0y \\u0111\\u1ed5i S\\u0110T s\\u1ebd \\u0111\\u01b0\\u1ee3c shop b\\u1ea3o h\\u00e0nh trong th\\u01a1i gian ch\\u1edd \\u0111\\u1ed5i S\\u0110T<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>- Kh\\u00e1ch H\\u00e0ng c\\u00f3 quy\\u1ec1n y\\u00eau c\\u1ea7u SHOP h\\u1ed7 tr\\u1ee3 c\\u00e0i th\\u00f4ng tin nh\\u01b0 Gmail, CMND (n\\u1ebfu \\u0111\\u01b0\\u1ee3c), LK FB (n\\u1ebfu \\u0111\\u01b0\\u1ee3c)<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>Trong th\\u1eddi gian ch\\u01b0a thay \\u0111\\u1ed5i th\\u00f4ng tin qu\\u00fd kh\\u00e1ch vui l\\u00f2ng KH\\u00d4NG N\\u1ea0P TI\\u1ec0N \\u0111\\u1ec3 tr\\u00e1nh th\\u01b0\\u1eddng h\\u1ee3p acc l\\u1ed7i shop s\\u1ebd KH\\u00d4NG ch\\u1ecbu tr\\u00e1ch nhi\\u1ec7m v\\u1ec1 s\\u1ed1 ti\\u1ec1n kh\\u00e1ch n\\u1ea1p<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>Vui L\\u00f2ng \\u0110\\u1ed5i M\\u1eadt Kh\\u1ea9u Ngay Sau Khi Mua Nick\\u00a0<\\/strong><strong>\\u00a0<\\/strong><a href=\\\\\\\"https:\\/\\/sso.garena.com\\/ui\\/login?app_id=10100&amp;redirect_uri=https%3A%2F%2Faccount.garena.com%2F%3Flocale_name%3DVN&amp;locale=vi-VN\\\\\\\"><strong>T\\u1ea1i \\u0110\\u00e2y<\\/strong><\\/a><\\/p>\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"},{\"id\":2,\"label\":\"Rank\",\"type\":\"select\",\"name\":\"rank\",\"value\":\"\\u0110\\u1ed3ng|B\\u1ea1c|V\\u00e0ng|B\\u1ea1ch Kim|Kim \",\"show\":\"on\"},{\"id\":3,\"label\":\"\\u0110\\u00e1 qu\\u00fd\",\"type\":\"select\",\"name\":\"daquy\",\"value\":\"Kh\\u00f4ng|C\\u00f3\",\"show\":\"on\"},{\"id\":4,\"label\":\"Trang ph\\u1ee5c\",\"type\":\"number\",\"name\":\"trangphuc\",\"value\":\"\",\"show\":\"on\"},{\"id\":5,\"label\":\"T\\u01b0\\u1edbng\",\"type\":\"number\",\"name\":\"tuong\",\"value\":\"\",\"show\":\"on\"}]}',1000,1),(43,2,1,'ACCOUNT','100-trung-nick-sieu-pham','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"100% TR\\u00daNG NICK SI\\u00caU PH\\u1ea8M\",\"thumb\":\"upload\\/product\\/9f8e24572f620fc9df0e3e1a6bf169bf.gif\",\"tag\":\"\\/upload\\/tag\\/tag35MO.png\",\"thele\":\"\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"}]}',100,1),(44,1,2,'ACCOUNT','mua-nick-free-fire-sieu-re','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"MUA NICK FREE FIRE SI\\u00caU R\\u1eba\",\"thumb\":\"upload\\/product\\/321df7c6dc353b7dbf60049824229c6e.gif\",\"tag\":\"\",\"thele\":\"\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"}]}',100,1),(45,2,2,'ACCOUNT','nick-free-fire-sale-90-','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"NICK FREE FIRE SALE 90%\",\"thumb\":\"upload\\/product\\/8b0147aacc75fee0b829964a5830221c.gif\",\"tag\":\"\",\"thele\":\"<p>Ch\\u00e0o m\\u1eebng b\\u1ea1n \\u0111\\u1ebfn v\\u1edbi ch\\u01b0\\u01a1ng tr\\u00ecnh \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"NICK FREE FIRE FLASH SALE TH\\u00c1NG 8\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\" ! T\\u1ea1i \\u0111\\u00e2y, b\\u1ea1n c\\u00f3 th\\u1ec3 t\\u00ecm th\\u1ea5y nh\\u1eefng t\\u00e0i kho\\u1ea3n VIP v\\u1edbi gi\\u00e1 c\\u1ef1c k\\u1ef3 h\\u1ea5p d\\u1eabn, gi\\u1ea3m \\u0111\\u1ebfn 90%. Ch\\u00fang t\\u00f4i s\\u1ebd c\\u1eadp nh\\u1eadt nh\\u1eefng t\\u00e0i kho\\u1ea3n HOT m\\u1ed7i ng\\u00e0y, v\\u1edbi s\\u1ed1 l\\u01b0\\u1ee3ng gi\\u1edbi h\\u1ea1n v\\u00e0 gi\\u00e1 c\\u1ef1c s\\u1ed1c \\u0111\\u1ec3 b\\u1ea1n c\\u00f3 th\\u1ec3 s\\u1edf h\\u1eefu nhanh ch\\u00f3ng. \\u0110\\u1eebng b\\u1ecf l\\u1ee1 c\\u01a1 h\\u1ed9i v\\u00e0 c\\u00f9ng nhau s\\u0103n l\\u00f9ng nh\\u1eefng t\\u00e0i kho\\u1ea3n VIP gi\\u00e1 r\\u1ebb t\\u1ea1i ch\\u01b0\\u01a1ng tr\\u00ecnh \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"NICK FREE FIRE FLASH SALE TH\\u00c1NG 8\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"<\\/p>\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"}]}',100,1),(46,3,2,'ACCOUNT','ban-nick-freefire-sever-indo','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"B\\u00c1N NICK FREEFIRE SEVER INDO\",\"thumb\":\"upload\\/product\\/d6ae3893c11bfe1df939e6a105daeca7.gif\",\"tag\":\"\",\"cash\":\"\",\"thele\":\"\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"on\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"select\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"}]}',100,1),(47,1,5,'RANDOM','ramdom-acc-toc-v4-100-co-mochi-v2','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"RAMDOM ACC T\\u1ed8C V4 100% C\\u00d3 MOCHI V2\",\"thumb\":\"upload\\/product\\/edd54c4e483277fa05280e9bbf3f737a.gif\",\"tag\":\"\\/upload\\/tag\\/tagZYR4.png\",\"cash\":\"9000\",\"thele\":\"\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"}]}',100,1),(48,2,5,'RANDOM','acc-100-toc-v4-random-gear','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"ACC 100% T\\u1ed8C V4 RANDOM GEAR\",\"thumb\":\"upload\\/product\\/780f9170a33bf9fc2886c82108c4bc5f.gif\",\"tag\":\"\\/upload\\/tag\\/tagZYR4.png\",\"cash\":\"9000\",\"thele\":\"<p><strong>SHOP CAM K\\u1ebeT Acc 100% T\\u1ed9c V4 : Random T\\u1ed9c\\u00a0<\\/strong><strong>Human, C\\u00e1, Th\\u1ecf, Cybord, Qu\\u1ef7, Thi\\u00ean Th\\u1ea7n<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>Random 1-5 Gear<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>T\\u1ec9 l\\u1ec7 cao CDK, Soul Guitar, Triple Katana<\\/strong><\\/p>\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"}]}',500,1),(49,3,5,'RANDOM','danh-muc-moi-acc-co-god-cdk-soul-guitar','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"DANH M\\u1ee4C ( M\\u1edaI ) ACC C\\u00d3 GOD - CDK - SOUL GUITAR\",\"thumb\":\"upload\\/product\\/f67f4ca37089058a0430da409358e130.gif\",\"tag\":\"\\/upload\\/tag\\/tagZYR4.png\",\"cash\":\"10000\",\"thele\":\"<p>Acc 100% C\\u00f3 GodHuman, CDK, Soul Guitar<\\/p>\\r\\n\\r\\n<p>Random tr\\u00e1i VIP<\\/p>\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"}]}',555,1),(50,4,5,'RANDOM','-sieu-moi-acc-co-trai-kitsune','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"( SI\\u00caU M\\u1edaI ) ACC C\\u00d3 TR\\u00c1I KITSUNE\",\"thumb\":\"upload\\/product\\/5f506c24f6f711f2d39cfa8d3d6ca579.gif\",\"tag\":\"\\/upload\\/tag\\/tagZYR4.png\",\"cash\":\"300000\",\"thele\":\"<p><strong>T\\u00e0i Kho\\u1ea3n Roblox Cam K\\u1ebft :<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>100% Acc C\\u00f3 Tr\\u00e1i Kitsune\\u00a0<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>Random Godhuman - CDK\\/SG<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>50% T\\u1ef7 l\\u1ec7 c\\u00f3 th\\u00eam Mochi , Leopard - C\\u00f3 acc c\\u00f3 2 tr\\u00e1i Kitsune<\\/strong><\\/p>\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"}]}',555,1),(51,5,5,'RANDOM','-sieu-hot-san-acc-blox-fruit-9k','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"(SI\\u00caU HOT) S\\u0102N ACC BLOX FRUIT 9K\",\"thumb\":\"upload\\/product\\/07e80fa8194f4a09797052de81567023.gif\",\"tag\":\"\\/upload\\/tag\\/tag35MO.png\",\"cash\":\"200000\",\"thele\":\"<p>RANDOM 30% LEOPARD, DOUGH v.v<\\/p>\\r\\n\\r\\n<p>RANDOM MELEE V2 C\\u1ef0C NGON<\\/p>\\r\\n\\r\\n<p>ACC LV TH\\u1ea4P NH\\u1ea4T 1XXX - MAX LEVEL<\\/p>\\r\\n\\r\\n<p>S\\u1ed0 L\\u01af\\u1ee2NG C\\u00d3 H\\u1ea0N CH\\u1ec8 200 ACC M\\u1ed6I NG\\u00c0Y<\\/p>\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"}]}',555,1),(52,1,7,'ACCOUNT','tai-khoan-lien-minh-huyen-thoai','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"T\\u00e0i Kho\\u1ea3n Li\\u00ean Minh Huy\\u1ec1n Tho\\u1ea1i\",\"thumb\":\"upload\\/product\\/e18059feb098f23bd60821180f3784c4.gif\",\"tag\":\"\\/upload\\/tag\\/tagZYR4.png\",\"thele\":\"<p><strong>- T\\u1ea5t c\\u1ea3 c&aacute;c t&agrave;i kho\\u1ea3n tr&ecirc;n shop \\u0111\\u1ec1u l&agrave; t&agrave;i kho\\u1ea3n riot. Anh em mua acc vui l&ograve;ng \\u0111\\u0103ng nh\\u1eadp riot kh&ocirc;ng ph\\u1ea3i \\u0111\\u0103ng nh\\u1eadp garena.<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>!!!&nbsp;CH&Uacute; &Yacute; : \\u0110&acirc;y l&agrave; t&agrave;i kho\\u1ea3n riot game.Mua xong acc b\\u1ea1n vui l&ograve;ng v&agrave;o link :&nbsp;<\\/strong><a href=\\\"\\\\\\\"><span style=\\\"color:#e74c3c\\\"><strong>https:\\/\\/account.riotgames.com\\/#personal-information<\\/strong><\\/span><\\/a><strong>&nbsp;<\\/strong><strong>V&agrave;o link tr&ecirc;n : \\u0110\\u1ed5i Mail - \\u0110\\u1ed5i M\\u1eadt Kh\\u1ea9u - B\\u1eadt X&aacute;c Minh 2 b\\u01b0\\u1edbc, t&agrave;i kho\\u1ea3n s\\u1ebd \\u0111\\u01b0\\u1ee3c b\\u1ea3o h&agrave;nh 1 th&aacute;ng k\\u1ec3 t\\u1eeb ng&agrave;y mua sau 1 th&aacute;ng n\\u1ebfu x\\u1ea3y ra t&igrave;nh tr\\u1ea1ng m\\u1ea5t acc shop kh&ocirc;ng ch\\u1ecbu tr&aacute;ch nhi\\u1ec7m<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>- M\\u1ecdi th\\u1eafc m\\u1eafc anh em li&ecirc;n h\\u1ec7 fanpage b&ecirc;n d\\u01b0\\u1edbi g&oacute;c ph\\u1ea3i m&agrave;n h&igrave;nh! xin c\\u1ea3m \\u01a1n!<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>Gi&aacute; Nick Li&ecirc;n Minh \\u0110ang Gi\\u1ea3m 50% Anh EM Mua Ngay N&agrave;o<\\/strong><\\/p>\\r\\n\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"},{\"id\":2,\"label\":\"Rank\",\"type\":\"select\",\"name\":\"rank\",\"value\":\"S\\u1eaft|\\u0110\\u1ed3ng|B\\u1ea1c|B\\u1ea1ch kim|Kim C\\u01b0\\u01a1ng|Cao th\\u1ee7\",\"show\":\"on\"},{\"id\":3,\"label\":\"T\\u01b0\\u1edbng\",\"type\":\"select\",\"name\":\"tuong\",\"value\":\"Annie|Olaf|Galio|Twisted Fate|Xin Zhao|Urgot|LeBlanc|Vladimir\",\"show\":\"on\"},{\"id\":4,\"label\":\"Trang ph\\u1ee5c\",\"type\":\"select\",\"name\":\"trangphuc\",\"value\":\"Annie G\\u00f4-t\\u00edch|Annie Qu\\u00e0ng Kh\\u0103n \\u0110\\u1ecf|Annie \\u1edf X\\u1ee9 Th\\u1ea7n Ti\\u00ean\",\"show\":\"on\"},{\"id\":5,\"label\":\"Linh th\\u00fa\",\"type\":\"select\",\"name\":\"linhthu\",\"value\":\"Th\\u1ee7y Th\\u1ea7n|Th\\u1ee7y Th\\u1ea7n Ngo\\u00e0i H\\u00e0nh Tinh|Th\\u1ee7y Th\\u1ea7n Ng\\u1ecdc \\u0110\\u1ebf\",\"show\":\"on\"}]}',1000,1),(53,2,7,'RANDOM','van-may-dtcl-trung-pet-tim','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"V\\u1eadn May \\u0110TCL Tr\\u00fang Pet T\\u00edm\",\"thumb\":\"upload\\/product\\/d2dcd8b81b8cb3e29812c4b60530ccad.png\",\"tag\":\"\\/upload\\/tag\\/tagZYR4.png\",\"cash\":\"200000\",\"thele\":\"<p style=\\\\\\\"text-align:center\\\\\\\"><strong>Th\\u1eed v\\u1eadn may \\u0110TCL 200K b\\u1ea1n ph\\u1ea3i ch\\u1ea5p nh\\u1eadn h\\u00ean xui<\\/strong><\\/p>\\r\\n\\r\\n<p style=\\\\\\\"text-align:center\\\\\\\">\\u2b50\\ufe0f<strong>\\u00a0100% Acc Tr\\u1eafng Th\\u00f4ng Tin :\\u00a0\\u0110\\u1ed5i \\u0110\\u01b0\\u1ee3c Email V\\u00e0 M\\u1eadt Kh\\u1ea9u<\\/strong>\\u2b50\\ufe0f<strong>\\u00a0<\\/strong><\\/p>\\r\\n\\r\\n<p style=\\\\\\\"text-align:center\\\\\\\"><strong>100% Tr\\u00fang Acc C\\u00f3 2 P\\u00e9t 3* Tr\\u1edf L\\u00eanHo\\u1eb7c Acc Tr\\u00ean 30 P\\u00e9t (Kh\\u00f4ng T\\u00ednh P\\u00e9t M\\u1eb7c \\u0110\\u1ecbnh)<\\/strong><\\/p>\\r\\n\\r\\n<p style=\\\\\\\"text-align:center\\\\\\\">\\u2b50\\ufe0f<strong>\\u00a0<\\/strong><strong>20% Tr\\u00fang Acc C\\u00f3 p\\u00e9t T\\u00edm<\\/strong><\\/p>\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"}]}',444,1),(54,3,7,'RANDOM','van-may-lien-minh-100k','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"V\\u1eadn May Li\\u00ean Minh 100k\",\"thumb\":\"upload\\/product\\/f6956d76baf9718c9f4372bd9688f569.png\",\"tag\":\"\\/upload\\/tag\\/tagZYR4.png\",\"cash\":\"100000\",\"thele\":\"<p><strong>Th\\u1eed v\\u1eadn may 100K b\\u1ea1n ph\\u1ea3i ch\\u1ea5p nh\\u1eadn h\\u00ean xui<\\/strong><\\/p>\\r\\n\\r\\n<p>\\u2705<strong>\\u00a0100% Acc \\u0110\\u00fang T\\u00e0i Kho\\u1ea3n V\\u00e0 M\\u1eadt Kh\\u1ea9u<\\/strong><\\/p>\\r\\n\\r\\n<p>\\u2705\\u00a0<strong>100% Acc Tr\\u1eafng Th\\u00f4ng Tin : \\u0110\\u1ed5i \\u0110\\u01b0\\u1ee3c Mail V\\u00e0 Pass<\\/strong><\\/p>\\r\\n\\r\\n<p>\\u2705\\u00a0<strong>100% Tr\\u00fang Acc Tr\\u00ean 20 t\\u01b0\\u1edbng skin h\\u00ean xui<\\/strong><\\/p>\\r\\n\\r\\n<p>\\u2705\\u00a0<strong>30% Tr\\u00fang Acc Kh\\u1ee7ng T\\u1eeb 200 \\u0110\\u1ebfn 500 Skin<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>Anh Em \\u0110\\u1ecdc K\\u0129 Th\\u00f4ng B\\u00e1o , Tr\\u00e1nh Hi\\u1ec3u Nh\\u1ea7m<\\/strong><strong>Ch\\u00fac Anh Em May M\\u1eafn<\\/strong><\\/p>\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"}]}',54353,1),(55,4,7,'RANDOM','tai-khoan-level-30-chua-rank','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"T\\u00e0i Kho\\u1ea3n Level 30 Ch\\u01b0a Rank\",\"thumb\":\"upload\\/product\\/94c8b670e01b20d1fe3dd7b5940716af.gif\",\"tag\":\"\",\"cash\":\"90000\",\"thele\":\"<p><strong>Acc Lever 30 Ch\\u01b0a Rank<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>\\u0110\\u1ed1i v\\u1edbi Acc TR\\u1eaeNG TH\\u00d4NG TIN<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>-B\\u1eaft bu\\u1ed9c ph\\u1ea3i \\u0111\\u1ed5i M\\u1eadt Kh\\u1ea9u sau khi giao d\\u1ecbch th\\u00e0nh c\\u00f4ng t\\u1ea1i WEB, B\\u00ean SHOP s\\u1ebd kh\\u00f4ng b\\u1ea3o h\\u00e0nh nh\\u1eefng Acc Tr\\u1eafng th\\u00f4ng tin<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>-SHOP ch\\u1ec9 b\\u1ea3o h\\u00e0nh Tr\\u01b0\\u1eddng H\\u1ee3p Acc B\\u1ecb C\\u1ea5m, Tranh Ch\\u1ea5p\\u0110\\u1ed1i v\\u1edbi Acc C\\u00f3 S\\u1ed1 \\u0110i\\u1ec7n Tho\\u1ea1i<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>-Do c\\u01a1 ch\\u1ebf c\\u1ee7a Garena m\\u1ed7i t\\u00e0i kho\\u1ea3n Garena ch\\u1ec9 \\u0111\\u01b0\\u1ee3c thay \\u0111\\u1ed5i th\\u00f4ng tin m\\u1ed7i 30 ng\\u00e0y m\\u1ed9t l\\u1ea7n<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>-N\\u00ean nh\\u1eefng t\\u00e0i kho\\u1ea3n c\\u00f3 S\\u0110T \\u1edf shop ch\\u01b0a t\\u1edbi ng\\u00e0y \\u0111\\u1ed5i S\\u0110T s\\u1ebd \\u0111\\u01b0\\u1ee3c shop b\\u1ea3o h\\u00e0nh trong th\\u01a1i gian ch\\u1edd \\u0111\\u1ed5i S\\u0110T<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>-Kh\\u00e1ch H\\u00e0ng c\\u00f3 quy\\u1ec1n y\\u00eau c\\u1ea7u SHOP h\\u1ed7 tr\\u1ee3 c\\u00e0i th\\u00f4ng tin nh\\u01b0 Gmail, CMND (n\\u1ebfu \\u0111\\u01b0\\u1ee3c)<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>Vui L\\u00f2ng \\u0110\\u1ed5i M\\u1eadt Kh\\u1ea9u Ngay Sau Khi Mua Nick\\u00a0<\\/strong><strong>\\u00a0<\\/strong><a href=\\\\\\\"https:\\/\\/sso.garena.com\\/ui\\/login?app_id=10100&amp;redirect_uri=https%3A%2F%2Faccount.garena.com%2F%3Flocale_name%3DVN&amp;locale=vi-VN\\\\\\\"><strong><u>T\\u1ea1i \\u0110\\u00e2y<\\/u><\\/strong><\\/a><\\/p>\\r\\n\\r\\n<p><strong>Gi\\u00e1 Nick Li\\u00ean Minh \\u0110ang Gi\\u1ea3m 30% Anh EM Mua Ngay N\\u00e0o<\\/strong><\\/p>\",\"data\":[{\"id\":0,\"label\":\"\",\"type\":\"input\",\"name\":\"\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"}]}',43543,1),(56,5,7,'RANDOM','tai-khoan-lmht-rank-cao','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"T\\u00e0i Kho\\u1ea3n LMHT Rank Cao\",\"thumb\":\"upload\\/product\\/a17911020354550b7dde4301f683484c.gif\",\"tag\":\"\\/upload\\/tag\\/tagZYR4.png\",\"cash\":\"150000\",\"thele\":\"<p><strong>- T\\u1ea5t c\\u1ea3 c\\u00e1c t\\u00e0i kho\\u1ea3n tr\\u00ean shop \\u0111\\u1ec1u l\\u00e0 t\\u00e0i kho\\u1ea3n riot. Anh em mua acc vui l\\u00f2ng \\u0111\\u0103ng nh\\u1eadp riot kh\\u00f4ng ph\\u1ea3i \\u0111\\u0103ng nh\\u1eadp garena.<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>!!!\\u00a0CH\\u00da \\u00dd : \\u0110\\u00e2y l\\u00e0 t\\u00e0i kho\\u1ea3n riot game.Mua xong acc b\\u1ea1n vui l\\u00f2ng v\\u00e0o link :\\u00a0<\\/strong><a href=\\\\\\\"https:\\/\\/account.riotgames.com\\/#personal-information\\\\\\\"><strong>https:\\/\\/account.riotgames.com\\/#personal-information<\\/strong><\\/a><strong>\\u00a0<\\/strong><strong>V\\u00e0o link tr\\u00ean : \\u0110\\u1ed5i Mail - \\u0110\\u1ed5i M\\u1eadt Kh\\u1ea9u - B\\u1eadt X\\u00e1c Minh 2 b\\u01b0\\u1edbc<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>- M\\u1ecdi th\\u1eafc m\\u1eafc anh em li\\u00ean h\\u1ec7 fanpage b\\u00ean d\\u01b0\\u1edbi g\\u00f3c ph\\u1ea3i m\\u00e0n h\\u00ecnh! xin c\\u1ea3m \\u01a1n!<\\/strong><\\/p>\\r\\n\\r\\n<p><strong>Gi\\u00e1 Nick Li\\u00ean Minh \\u0110ang Gi\\u1ea3m 50% Anh EM Mua Ngay N\\u00e0o<\\/strong><\\/p>\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"}]}',454,1),(57,1,1,'ACCOUNT','garena-lien-quan-mobile','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"Garena Li\\u00ean Qu\\u00e2n Mobile\",\"thumb\":\"upload\\/product\\/de1c2f15b80660e588307b0605e069b7.jpg\",\"tag\":\"\\/upload\\/tag\\/tag35MO.png\",\"thele\":\"<p>dsadsada<\\/p>\\r\\n\",\"data\":[{\"id\":0,\"label\":\"T\\u00e0i kho\\u1ea3n\",\"type\":\"input\",\"name\":\"taikhoan\",\"value\":\"\",\"show\":\"off\"},{\"id\":1,\"label\":\"M\\u1eadt kh\\u1ea9u\",\"type\":\"password\",\"name\":\"matkhau\",\"value\":\"\",\"show\":\"off\"},{\"id\":2,\"label\":\"M\\u00f4 t\\u1ea3\",\"type\":\"input\",\"name\":\"mota\",\"value\":\"\",\"show\":\"on\"},{\"id\":3,\"label\":\"Rank\",\"type\":\"select\",\"name\":\"rank\",\"value\":\"\\u0110\\u1ed3ng|B\\u1ea1c|V\\u00e0ng|Kim c\\u01b0\\u01a1ng\",\"show\":\"on\"},{\"id\":4,\"label\":\"T\\u01b0\\u1edbng\",\"type\":\"number\",\"name\":\"tuong\",\"value\":\"\",\"show\":\"on\"}]}',2000,1),(58,0,8,'ACCOUNT','huhuuu','{\"author\":\"SIEUTHICODE.NET\",\"name_product\":\"huhuuu\",\"thumb\":\"upload\\/product\\/eb1d0326ff54bb21b86daa2bd1fc7afd.jpg\",\"tag\":\"\",\"cash\":\"\",\"thele\":\"<p>huhu<\\/p>\\r\\n\",\"data\":[{\"id\":0,\"label\":\"huhuuu\",\"type\":\"input\",\"name\":\"huhuuu\",\"value\":\"\",\"show\":\"on\"}]}',666,1);
/*!40000 ALTER TABLE `subcategory` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tag`
--

DROP TABLE IF EXISTS `tag`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tag` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text DEFAULT NULL,
  `images` text DEFAULT NULL,
  `create_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tag`
--

LOCK TABLES `tag` WRITE;
/*!40000 ALTER TABLE `tag` DISABLE KEYS */;
INSERT INTO `tag` (`id`, `name`, `images`, `create_date`) VALUES (2,'30%','/upload/tag/tagKMX1.png','2024-05-27 10:42:31'),(3,'NEW','/upload/tag/tagZYR4.png','2024-05-27 10:42:53'),(4,'Giảm giá','/upload/tag/tag35MO.png','2024-05-27 10:44:46');
/*!40000 ALTER TABLE `tag` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_pusher`
--

DROP TABLE IF EXISTS `tb_pusher`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tb_pusher` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pusher_app_id` varchar(255) NOT NULL,
  `pusher_cluster` varchar(255) NOT NULL,
  `pusher_key` varchar(255) NOT NULL,
  `pusher_secret` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_pusher`
--

LOCK TABLES `tb_pusher` WRITE;
/*!40000 ALTER TABLE `tb_pusher` DISABLE KEYS */;
INSERT INTO `tb_pusher` (`id`, `pusher_app_id`, `pusher_cluster`, `pusher_key`, `pusher_secret`) VALUES (1,'1480595','ap1','c9bc97f3df0bcbdaac9f','36d054c24dc95cea587b');
/*!40000 ALTER TABLE `tb_pusher` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_coupon_used`
--

DROP TABLE IF EXISTS `tbl_coupon_used`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_coupon_used` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `coupon_id` int(11) NOT NULL DEFAULT 0,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `trans_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `createdate` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_coupon_used`
--

LOCK TABLES `tbl_coupon_used` WRITE;
/*!40000 ALTER TABLE `tbl_coupon_used` DISABLE KEYS */;
/*!40000 ALTER TABLE `tbl_coupon_used` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_coupons`
--

DROP TABLE IF EXISTS `tbl_coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_coupons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `amount` int(11) NOT NULL DEFAULT 0,
  `used` int(11) NOT NULL DEFAULT 0,
  `discount` float NOT NULL DEFAULT 0,
  `createdate` datetime NOT NULL,
  `updatedate` datetime NOT NULL,
  `min` int(11) NOT NULL DEFAULT 1000,
  `max` int(11) NOT NULL DEFAULT 10000000,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_coupons`
--

LOCK TABLES `tbl_coupons` WRITE;
/*!40000 ALTER TABLE `tbl_coupons` DISABLE KEYS */;
/*!40000 ALTER TABLE `tbl_coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `top`
--

DROP TABLE IF EXISTS `top`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `top` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) DEFAULT NULL,
  `amount` int(11) DEFAULT NULL,
  `method` text DEFAULT NULL,
  `created_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `top`
--

LOCK TABLES `top` WRITE;
/*!40000 ALTER TABLE `top` DISABLE KEYS */;
/*!40000 ALTER TABLE `top` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` text DEFAULT NULL,
  `password` text DEFAULT NULL,
  `name` text DEFAULT NULL,
  `email` text DEFAULT NULL,
  `level` varchar(50) DEFAULT 'member',
  `ctv` int(11) DEFAULT 0,
  `ctv_account` int(11) DEFAULT 0,
  `ctv_boosting` int(11) DEFAULT 0,
  `token` text DEFAULT NULL,
  `ip` text DEFAULT NULL,
  `device` text DEFAULT NULL,
  `otp` text DEFAULT NULL,
  `token_password` text CHARACTER SET utf8 COLLATE utf8_vietnamese_ci DEFAULT NULL,
  `money` int(11) NOT NULL DEFAULT 0,
  `cost` int(11) NOT NULL DEFAULT 0,
  `coin` int(11) NOT NULL DEFAULT 0,
  `total_money` int(11) NOT NULL DEFAULT 0,
  `chietkhau` int(11) NOT NULL DEFAULT 0,
  `chietkhau_banacc` int(11) NOT NULL DEFAULT 0,
  `maxprice` int(11) NOT NULL DEFAULT 0,
  `role_category` text DEFAULT NULL,
  `banned` bigint(20) NOT NULL DEFAULT 0,
  `telegram_id` text DEFAULT NULL,
  `telegram_token` text DEFAULT NULL,
  `status_telegram` int(11) NOT NULL DEFAULT 0,
  `create_date` text DEFAULT NULL,
  `time_session` text DEFAULT NULL,
  `login_attempts` int(11) DEFAULT 0,
  `provider` text DEFAULT NULL,
  `provider_id` text DEFAULT NULL,
  `secretkey` text DEFAULT NULL,
  `status_2fa` int(11) DEFAULT 0,
  `ref_id` int(11) DEFAULT 0,
  `ref_click` int(11) DEFAULT 0,
  `ref_money` int(11) DEFAULT 0,
  `ref_total_money` int(11) DEFAULT 0,
  `ref_amount` int(11) DEFAULT 0,
  `ref_ck` int(11) DEFAULT 0,
  `debit` int(11) DEFAULT 0,
  `noti_extend` int(11) DEFAULT 0,
  `time_request` int(11) DEFAULT 0,
  `gift` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `username`, `password`, `name`, `email`, `level`, `ctv`, `ctv_account`, `ctv_boosting`, `token`, `ip`, `device`, `otp`, `token_password`, `money`, `cost`, `coin`, `total_money`, `chietkhau`, `chietkhau_banacc`, `maxprice`, `role_category`, `banned`, `telegram_id`, `telegram_token`, `status_telegram`, `create_date`, `time_session`, `login_attempts`, `provider`, `provider_id`, `secretkey`, `status_2fa`, `ref_id`, `ref_click`, `ref_money`, `ref_total_money`, `ref_amount`, `ref_ck`, `debit`, `noti_extend`, `time_request`, `gift`) VALUES (2,'chicken','7c4a8d09ca3762af61e59520943dc26494f8941b',NULL,'sadas@gmail.com','admin',1,1,1,'00081fbda04119589e77caa2b431b91a','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36',NULL,NULL,610000,390000,20,0,0,0,0,NULL,0,NULL,NULL,0,'2024/10/25 09:02:13','1738764153',0,NULL,NULL,'QJRYHTIE3C4EVLXW',0,0,0,0,0,0,0,0,0,0,1),(8,'chicken123','7c4a8d09ca3762af61e59520943dc26494f8941b',NULL,NULL,'member',0,0,0,'d14b41e17a871b264bc095fab74ebcf5','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36',NULL,NULL,0,0,0,0,0,0,0,NULL,0,NULL,NULL,0,'2025/02/04 13:56:48',NULL,0,NULL,NULL,'I5ULPB6DYKMOV7QA',0,0,0,0,0,0,0,0,0,0,0),(9,'cuccut123','d9a7b43d50ac7e36de03e0336b56a223a640aa8b',NULL,'cuccut123@gmail.com','admin',0,0,0,'5d2509bf1733f5b2d5e3af6e525ef3c4','118.70.99.194','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36',NULL,NULL,0,0,0,0,0,0,0,NULL,0,NULL,NULL,0,'2026/01/09 15:47:24','1768022184',0,NULL,NULL,'QTWYGIJB74MWS6NJ',0,0,0,0,0,0,0,0,0,1767949175,0),(10,'test123','d9a7b43d50ac7e36de03e0336b56a223a640aa8b',NULL,'test123@gmail.com','member',1,1,0,'7f84d2a1501dcdc27e678f622479a756','118.70.99.194','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36',NULL,NULL,0,0,0,0,0,0,0,'41',0,NULL,NULL,0,'2026/01/09 16:12:36',NULL,0,NULL,NULL,'QH2JQDHESMMVYWWG',0,0,0,0,0,0,0,0,0,0,0);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `withdraw_ctv`
--

DROP TABLE IF EXISTS `withdraw_ctv`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `withdraw_ctv` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `trans_id` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `bank` text DEFAULT NULL,
  `stk` text DEFAULT NULL,
  `name` text DEFAULT NULL,
  `amount` int(11) DEFAULT 0,
  `status` int(11) DEFAULT 0,
  `create_gettime` datetime DEFAULT NULL,
  `update_gettime` datetime DEFAULT NULL,
  `reason` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `withdraw_ctv`
--

LOCK TABLES `withdraw_ctv` WRITE;
/*!40000 ALTER TABLE `withdraw_ctv` DISABLE KEYS */;
/*!40000 ALTER TABLE `withdraw_ctv` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `withdraw_logs`
--

DROP TABLE IF EXISTS `withdraw_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `withdraw_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `unit` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `user_note` varchar(255) DEFAULT NULL,
  `admin_note` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `username` varchar(255) NOT NULL,
  `current_balance` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `withdraw_logs`
--

LOCK TABLES `withdraw_logs` WRITE;
/*!40000 ALTER TABLE `withdraw_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `withdraw_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `withdraw_ref`
--

DROP TABLE IF EXISTS `withdraw_ref`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `withdraw_ref` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `trans_id` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `bank` text DEFAULT NULL,
  `stk` text DEFAULT NULL,
  `name` text DEFAULT NULL,
  `amount` int(11) DEFAULT 0,
  `status` int(11) DEFAULT 0,
  `create_gettime` datetime DEFAULT NULL,
  `update_gettime` datetime DEFAULT NULL,
  `reason` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `withdraw_ref`
--

LOCK TABLES `withdraw_ref` WRITE;
/*!40000 ALTER TABLE `withdraw_ref` DISABLE KEYS */;
/*!40000 ALTER TABLE `withdraw_ref` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'tshopautosite_1'
--

--
-- Dumping routines for database 'tshopautosite_1'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-01-10  0:17:06
